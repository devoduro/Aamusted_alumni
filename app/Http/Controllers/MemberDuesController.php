<?php

namespace App\Http\Controllers;

use App\Models\DuesCreditTopup;
use App\Models\MemberPayment;
use App\Models\PaymentAttempt;
use App\Services\DuesCreditService;
use App\Services\SpesoClient;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

/** A signed-in member paying alumni dues ahead of time (carried forward as credit against future invoices). */
class MemberDuesController extends Controller
{
    public function __construct(private DuesCreditService $credits) {}

    public function topup(Request $request)
    {
        if (! SpesoClient::configured()) {
            return response()->json(['message' => 'Online payment is not available right now. Please try again later.'], 503);
        }
        $request->merge(['momo_number' => Phone::clean($request->input('momo_number'))]);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:20000'],
            'network' => ['required', Rule::in(array_keys(SpesoClient::NETWORKS))],
            'momo_number' => ['required', 'regex:/^0\d{9}$/'],
        ], ['momo_number.regex' => 'Enter the 10-digit mobile money number, e.g. 0241234567.']);

        $member = $request->user('member');
        if (DuesCreditTopup::where('member_id', $member->id)->where('status', 'awaiting')->where('payment_requested_at', '>', now()->subMinutes(2))->exists()) {
            return response()->json(['message' => 'A payment prompt was just sent to your phone. Approve it, or wait a moment and try again.'], 429);
        }

        try {
            $topup = $this->credits->request($member, (float) $data['amount'], $data['momo_number'], $data['network']);
        } catch (Throwable $e) {
            report($e);

            // Speso answers 503 when it cannot reach the mobile money operator; anything else is usually the number or network.
            $down = str_contains($e->getMessage(), 'connect to payment provider');

            return response()->json(['message' => $down
                ? 'The mobile money service is not responding right now (it is on the payment provider\'s side). Nothing was charged. Please try again in a few minutes.'
                : 'We could not send the payment prompt: ' . $e->getMessage()], $down ? 503 : 422);
        }

        return response()->json(['reference' => $topup->reference, 'message' => 'Approve the payment prompt on your phone.']);
    }

    /** Start (or resume) paying the annual dues that activate the account; lands on the Speso pay page. */
    public function activate(Request $request, \App\Services\DuesService $dues)
    {
        $member = $request->user('member');
        if ($member->isActivated()) {
            return back()->with('success', 'Your account is already active.');
        }

        return redirect($dues->activationInvoice($member)->payUrl());
    }

    /** Every payment the member made or tried: online attempts (failed ones included) plus payments recorded by the office. */
    public function history(Request $request)
    {
        $member = $request->user('member');
        $filter = in_array($request->query('status'), ['successful', 'failed', 'pending'], true) ? $request->query('status') : 'all';

        $attempts = PaymentAttempt::where('member_id', $member->id)->latest('id')->get();
        $onlinePaymentIds = $attempts->pluck('member_payment_id')->filter()->all();
        $statusMap = ['completed' => 'successful', 'failed' => 'failed', 'expired' => 'failed', 'requested' => 'pending', 'awaiting' => 'pending', 'review' => 'pending'];

        $rows = $attempts->map(fn (PaymentAttempt $a) => [
            'date' => $a->created_at,
            'description' => $a->description,
            'amount' => (float) $a->amount,
            'method' => trim('Mobile Money ' . (SpesoClient::NETWORKS[$a->network] ?? $a->network) . ($a->mobile ? ' · ' . substr($a->mobile, 0, 3) . '****' . substr($a->mobile, -3) : '')),
            'reference' => $a->payment?->receipt_number ?? $a->speso_reference,
            'group' => $statusMap[$a->status] ?? 'pending',
            'label' => $a->status_label,
            'note' => $a->failure_reason,
        ])->concat(
            MemberPayment::where('member_id', $member->id)->whereNotIn('id', $onlinePaymentIds)->get()->map(fn (MemberPayment $p) => [
                'date' => $p->created_at ?? $p->payment_date,
                'description' => $p->description ?: ucwords(str_replace('_', ' ', (string) $p->payment_type)),
                'amount' => (float) $p->amount,
                'method' => ucwords(str_replace('_', ' ', (string) $p->payment_method)),
                'reference' => $p->receipt_number,
                'group' => $p->status === 'confirmed' ? 'successful' : ($p->status === 'pending' ? 'pending' : 'failed'),
                'label' => ucfirst((string) $p->status),
                'note' => null,
            ])
        )->sortByDesc('date')->values();

        $counts = ['all' => $rows->count()] + $rows->countBy('group')->all() + ['successful' => 0, 'failed' => 0, 'pending' => 0];
        $totalPaid = $rows->where('group', 'successful')->sum('amount');
        $shown = $filter === 'all' ? $rows : $rows->where('group', $filter)->values();
        $page = new \Illuminate\Pagination\LengthAwarePaginator($shown->forPage((int) $request->query('page', 1), 20)->values(), $shown->count(), 20,
            null, ['path' => $request->url(), 'query' => $request->query()]);

        return view('member.payments.index', compact('page', 'counts', 'filter', 'totalPaid'));
    }

    /** Polled while the member approves the prompt; asks Speso so it works without webhooks. */
    public function status(Request $request, string $reference)
    {
        $topup = DuesCreditTopup::where('reference', $reference)->where('member_id', $request->user('member')->id)->firstOrFail();
        $state = $this->credits->verify($topup);
        $member = $request->user('member')->fresh();

        return response()->json(['state' => $state === 'unreachable' ? 'awaiting' : $state, 'credit' => number_format((float) $member->dues_credit, 2)]);
    }
}
