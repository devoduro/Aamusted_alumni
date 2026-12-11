<?php

namespace App\Http\Controllers;

use App\Models\DuesInvoice;
use App\Services\DuesService;
use App\Services\SpesoClient;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Throwable;

/** Public, signed page a member lands on from the emailed/texted link. No login needed. */
class DuesPayController extends Controller
{
    public function __construct(private DuesService $dues) {}

    public function show(DuesInvoice $invoice)
    {
        if ($invoice->status === 'awaiting') {
            $this->dues->verify($invoice);
        }
        $invoice->load('member:id,first_name,last_name,phone', 'plan:id,name');

        return view('dues.pay', ['invoice' => $invoice->fresh(['member', 'plan']), 'networks' => SpesoClient::NETWORKS, 'enabled' => SpesoClient::configured()]);
    }

    public function pay(Request $request, DuesInvoice $invoice)
    {
        abort_unless(in_array($invoice->status, ['pending', 'awaiting'], true), 404);
        if (! SpesoClient::configured()) {
            return back()->with('pay_error', 'Online payment is not available right now. Please try again later.');
        }
        $request->merge(['momo_number' => Phone::clean($request->input('momo_number'))]);
        $data = $request->validate([
            'momo_number' => ['required', 'regex:/^0\d{9}$/'],
            'network' => ['required', Rule::in(array_keys(SpesoClient::NETWORKS))],
        ], ['momo_number.regex' => 'Enter the 10-digit mobile money number, e.g. 0241234567.']);

        // A prompt may already have been approved: ask Speso before sending another.
        if ($this->dues->verify($invoice) === 'paid') {
            return redirect($invoice->payUrl());
        }

        try {
            $this->dues->request($invoice->refresh(), $data['momo_number'], $data['network']);
        } catch (Throwable $e) {
            report($e);

            return redirect($invoice->payUrl())->with('pay_error', str_contains($e->getMessage(), 'connect to payment provider')
                ? 'The mobile money service is not responding right now. Nothing was charged. Please try again in a few minutes.'
                : 'We could not send the payment prompt. Check the number and network, then try again.');
        }

        return redirect($invoice->payUrl());
    }

    /** Polled by the waiting page; asks Speso so it works without webhooks. */
    public function status(DuesInvoice $invoice)
    {
        if ($invoice->status === 'awaiting') {
            Cache::remember("dues-poll:{$invoice->id}", 4, fn () => $this->dues->verify($invoice));
            // A prompt nobody answered should not block a retry forever.
            $invoice->refresh();
            if ($invoice->status === 'awaiting' && $invoice->payment_requested_at?->lte(now()->subMinutes((int) config('services.speso.prompt_timeout', 30)))) {
                $invoice->update(['status' => 'pending']);
                \App\Models\PaymentAttempt::expire($invoice->payment_order_id);
            }
        }

        return response()->json(['state' => $invoice->fresh()->status]);
    }
}
