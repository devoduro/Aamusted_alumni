<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\DuesInvoice;
use App\Models\DuesPlan;
use App\Models\Member;
use App\Models\MemberPayment;
use App\Services\DuesService;
use App\Services\SpesoClient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DuesController extends Controller
{
    public function __construct(private DuesService $dues) {}

    public function index(Request $request)
    {
        $plans = DuesPlan::withCount(['invoices as paid_count' => fn ($q) => $q->where('status', 'paid'), 'invoices as outstanding_count' => fn ($q) => $q->outstanding()])
            ->orderByDesc('is_active')->orderBy('name')->get();

        $invoices = DuesInvoice::with(['member:id,first_name,last_name,phone,email', 'plan:id,name'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('plan'), fn ($q) => $q->where('dues_plan_id', $request->plan))
            ->when($request->filled('q'), function ($q) use ($request) {
                $s = '%' . $request->q . '%';
                $q->whereHas('member', fn ($m) => $m->where('first_name', 'like', $s)->orWhere('last_name', 'like', $s)->orWhere('phone', 'like', $s)->orWhere('email', 'like', $s));
            })
            ->latest('id')->paginate(15)->withQueryString();

        $stats = [
            'collected_total' => (float) DuesInvoice::where('status', 'paid')->sum('amount'),
            'collected_month' => (float) DuesInvoice::where('status', 'paid')->whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('amount'),
            'outstanding' => (float) DuesInvoice::outstanding()->sum('amount'),
            'outstanding_count' => DuesInvoice::outstanding()->count(),
            'paid_count' => DuesInvoice::where('status', 'paid')->count(),
        ];
        $all = $stats['paid_count'] + $stats['outstanding_count'];
        $stats['rate'] = $all ? round($stats['paid_count'] / $all * 100) : 0;

        return view('admin.dues.index', [
            'plans' => $plans, 'invoices' => $invoices, 'stats' => $stats,
            'speso' => SpesoClient::configured(), 'smsProvider' => config('services.sms.provider'),
        ]);
    }

    public function storePlan(Request $request)
    {
        DuesPlan::create($this->validated($request) + ['created_by' => auth()->id()]);

        return back()->with('success', 'Dues plan created.');
    }

    public function updatePlan(Request $request, DuesPlan $plan)
    {
        $data = $this->validated($request);
        // Changing the amount must not rewrite invoices members already hold; it applies to the next send.
        if ($plan->reminder_frequency !== $data['reminder_frequency'] && ! $request->filled('next_send_on')) {
            $data['next_send_on'] = $plan->followingSendDate($plan->last_sent_at);
        }
        $plan->update($data);

        return back()->with('success', 'Dues plan updated. New amount applies to the next send.');
    }

    public function destroyPlan(DuesPlan $plan)
    {
        if ($plan->invoices()->where('status', 'paid')->exists()) {
            $plan->update(['is_active' => false]);

            return back()->with('error', 'This plan has paid invoices, so it was deactivated instead of deleted.');
        }
        $plan->delete();

        return back()->with('success', 'Dues plan deleted.');
    }

    /** Issue this period's invoices and send the pay link to members now. */
    public function sendNow(DuesPlan $plan)
    {
        abort_unless($plan->is_active, 422, 'Activate the plan first.');
        $s = $this->dues->sendPlan($plan);

        return back()->with('success', "Pay link sent to {$s['members']} member(s): {$s['emailed']} email, {$s['texted']} SMS. {$s['skipped_paid']} already paid"
            . ($s['no_contact'] ? ", {$s['no_contact']} had no reachable email or phone." : '.'));
    }

    public function resend(DuesInvoice $invoice)
    {
        abort_if(in_array($invoice->status, ['paid', 'cancelled'], true), 422, 'Invoice is closed.');
        $r = $this->dues->notify($invoice);

        return back()->with($r['email'] || $r['sms'] ? 'success' : 'error', $r['email'] || $r['sms'] ? 'Pay link resent.' : 'Could not reach this member: ' . ($invoice->fresh()->last_error ?: 'no email or phone on file.'));
    }

    public function cancel(DuesInvoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Paid invoices cannot be cancelled.');
        }
        $invoice->update(['status' => 'cancelled']);

        return back()->with('success', 'Invoice cancelled.');
    }

    /** Printable report of dues and/or contributions. */
    public function report(Request $request)
    {
        $data = $request->validate([
            'type' => ['nullable', Rule::in(['dues', 'contributions', 'all'])],
            'from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from'],
            'chapter' => ['nullable', 'string', 'max:100'], 'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
        ]);
        $type = $data['type'] ?? 'all';
        $from = $data['from'] ?? now()->startOfYear()->toDateString();
        $to = $data['to'] ?? now()->toDateString();

        $members = Member::query()
            ->when($data['chapter'] ?? null, fn ($q, $v) => $q->where('chapter', $v))
            ->when($data['graduation_year'] ?? null, fn ($q, $v) => $q->where('graduation_year', $v))
            ->get(['id', 'member_id', 'first_name', 'last_name', 'graduation_year', 'chapter', 'phone'])->keyBy('id');
        $ids = $members->keys();

        $dues = MemberPayment::where('payment_type', 'alumni_dues')->where('status', 'confirmed')->whereBetween('payment_date', [$from, $to])
            ->whereIn('member_id', $ids)->selectRaw('member_id, SUM(amount) total, COUNT(*) n, MAX(payment_date) last_date')->groupBy('member_id')->get()->keyBy('member_id');
        $other = MemberPayment::where('payment_type', '!=', 'alumni_dues')->where('status', 'confirmed')->whereBetween('payment_date', [$from, $to])
            ->whereIn('member_id', $ids)->selectRaw('member_id, SUM(amount) total')->groupBy('member_id')->get()->keyBy('member_id');
        $gifts = Donation::where('status', 'confirmed')->whereBetween('donation_date', [$from, $to])->whereIn('member_id', $ids)
            ->selectRaw('member_id, SUM(amount) total')->groupBy('member_id')->get()->keyBy('member_id');

        $rows = $members->map(function ($m) use ($dues, $other, $gifts) {
            $d = (float) ($dues[$m->id]->total ?? 0);
            $c = (float) ($other[$m->id]->total ?? 0) + (float) ($gifts[$m->id]->total ?? 0);

            return ['member' => $m, 'dues' => $d, 'contrib' => $c, 'last' => $dues[$m->id]->last_date ?? null];
        })->filter(fn ($r) => match ($type) { 'dues' => $r['dues'] > 0, 'contributions' => $r['contrib'] > 0, default => $r['dues'] > 0 || $r['contrib'] > 0 })
            ->sortByDesc(fn ($r) => $r['dues'] + $r['contrib'])->values();

        $unpaid = $type === 'contributions' ? collect() : $members->filter(fn ($m) => ! isset($dues[$m->id]))->sortBy('last_name')->values();

        return view('admin.dues.report', [
            'rows' => $rows, 'unpaid' => $unpaid, 'type' => $type, 'from' => $from, 'to' => $to,
            'totals' => ['dues' => $rows->sum('dues'), 'contrib' => $rows->sum('contrib')],
            'chapters' => Member::whereNotNull('chapter')->distinct()->orderBy('chapter')->pluck('chapter'),
            'filters' => $data,
        ]);
    }

    private function validated(Request $request): array
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'cycle' => ['required', Rule::in(['monthly', 'yearly'])],
            'reminder_frequency' => ['required', Rule::in(array_keys(DuesPlan::FREQUENCIES))],
            'audience' => ['required', Rule::in(['all', 'verified'])],
            'next_send_on' => ['nullable', 'date', 'after_or_equal:today'],
        ]);
        $d['send_email'] = $request->boolean('send_email');
        $d['send_sms'] = $request->boolean('send_sms');
        $d['is_active'] = $request->boolean('is_active');
        if (! $d['send_email'] && ! $d['send_sms']) {
            abort(422, 'Choose at least one channel (email or SMS).');
        }
        $d['next_send_on'] = $d['next_send_on'] ?? now()->toDateString();

        return $d;
    }
}
