<?php

namespace App\Services;

use App\Mail\DuesPaymentLinkMail;
use App\Models\DuesInvoice;
use App\Models\DuesPlan;
use App\Models\Member;
use App\Models\MemberPayment;
use App\Models\PaymentAttempt;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Alumni dues: issue an invoice per member, send the pay link by email/SMS, collect through Speso.
 * Speso is the authority on whether money moved. The webhook, the pay-page poll and speso:reconcile
 * all funnel into apply(), which is idempotent and row-locked so a payment is recorded exactly once.
 */
class DuesService
{
    public function __construct(private MNotifyService $sms) {}

    /** Issue (or re-use) this period's invoice for every targeted member and send the link. */
    public function sendPlan(DuesPlan $plan): array
    {
        $stats = ['members' => 0, 'emailed' => 0, 'texted' => 0, 'skipped_paid' => 0, 'no_contact' => 0, 'paid_from_credit' => 0];
        $label = $plan->periodLabel();

        $query = Member::active()->when($plan->audience === 'verified', fn ($q) => $q->verified());
        $query->orderBy('id')->chunkById(100, function ($members) use ($plan, $label, &$stats) {
            foreach ($members as $member) {
                $invoice = DuesInvoice::firstOrCreate(
                    ['dues_plan_id' => $plan->id, 'member_id' => $member->id, 'period_label' => $label],
                    ['amount' => $plan->amount, 'due_date' => today()->addDays(14), 'status' => 'pending']
                );
                if ($invoice->status === 'paid') {
                    $stats['skipped_paid']++;

                    continue;
                }
                if ($invoice->status === 'cancelled') {
                    continue;
                }
                // Dues paid in advance are used up first; a fully covered invoice needs no payment link.
                if ($this->applyCredit($invoice->setRelation('member', $member)->setRelation('plan', $plan))) {
                    $stats['paid_from_credit']++;

                    continue;
                }
                $stats['members']++;
                $sent = $this->notify($invoice->setRelation('member', $member)->setRelation('plan', $plan));
                $stats['emailed'] += $sent['email'] ? 1 : 0;
                $stats['texted'] += $sent['sms'] ? 1 : 0;
                $stats['no_contact'] += ($sent['email'] || $sent['sms']) ? 0 : 1;
            }
        });

        $plan->update(['last_sent_at' => now(), 'next_send_on' => $plan->followingSendDate()]);

        return $stats;
    }

    /** Send the pay link for one invoice. Returns which channels went out. */
    public function notify(DuesInvoice $invoice): array
    {
        $invoice->loadMissing('member', 'plan');
        $member = $invoice->member;
        $plan = $invoice->plan;
        $out = ['email' => false, 'sms' => false];
        $errors = [];

        if ($plan->send_email && filled($member->email)) {
            try {
                Mail::to($member->email)->send(new DuesPaymentLinkMail($invoice));
                $out['email'] = true;
            } catch (Throwable $e) {
                report($e);
                $errors[] = 'email: ' . mb_substr($e->getMessage(), 0, 80);
            }
        }

        if ($plan->send_sms && filled($member->phone) && $member->receive_sms !== false) {
            $text = "Dear {$member->first_name}, your USTED Alumni {$plan->name} ({$invoice->period_label}) of GHS "
                . number_format($invoice->payable, 2) . " is due. Pay securely with Mobile Money: " . $invoice->payUrl();
            $r = $this->sms->sendSMS($member->phone, $text);
            $out['sms'] = (bool) ($r['success'] ?? false);
            if (! $out['sms']) {
                $errors[] = 'sms: ' . mb_substr((string) ($r['error'] ?? $r['message'] ?? 'failed'), 0, 80);
            }
        }

        $invoice->update([
            'last_sent_at' => ($out['email'] || $out['sms']) ? now() : $invoice->last_sent_at,
            'send_count' => $invoice->send_count + (($out['email'] || $out['sms']) ? 1 : 0),
            'last_error' => $errors ? implode('; ', $errors) : null,
        ]);

        return $out;
    }

    /** This year's activation invoice for a member: created on first use, reused afterwards. Credit already held is applied to it. */
    public function activationInvoice(Member $member): DuesInvoice
    {
        $plan = DuesPlan::activation();
        $invoice = DuesInvoice::firstOrCreate(
            ['dues_plan_id' => $plan->id, 'member_id' => $member->id, 'period_label' => $plan->periodLabel()],
            ['amount' => $plan->amount, 'due_date' => today()->addDays(14), 'status' => 'pending']
        );
        if ($invoice->status === 'cancelled') {
            $invoice->update(['status' => 'pending', 'credit_applied' => 0]);
        }
        $this->applyCredit($invoice->setRelation('member', $member)->setRelation('plan', $plan));

        return $invoice->fresh();
    }

    /** A paid activation invoice switches the account on. Safe to call repeatedly. */
    private function activateIfNeeded(DuesInvoice $invoice): void
    {
        $invoice->loadMissing('plan');
        if ($invoice->plan?->is_activation) {
            Member::whereKey($invoice->member_id)->whereNull('activated_at')->update(['activated_at' => now()]);
        }
    }

    /** Send the MoMo prompt. Rethrows when Speso is unreachable or refuses. */
    public function request(DuesInvoice $invoice, string $mobile, string $network): void
    {
        $attempt = $invoice->payment_attempts + 1;
        // Unique per request: Speso refuses a reused order_id, and a previous try may have reached it even if we never heard back.
        $orderId = 'DUES-' . $invoice->reference . '-' . $attempt . '-' . strtoupper(Str::random(4));
        PaymentAttempt::expire($invoice->payment_order_id, 'Replaced by a newer payment attempt.');
        $invoice->update(['payment_order_id' => $orderId]);   // so a late webhook or a status check can still find it

        $invoice->loadMissing('plan');
        $log = PaymentAttempt::create([
            'member_id' => $invoice->member_id, 'kind' => 'dues', 'dues_invoice_id' => $invoice->id, 'order_id' => $orderId,
            'description' => trim(($invoice->plan?->name ?? 'Alumni dues') . ' ' . $invoice->period_label),
            'amount' => $invoice->payable, 'network' => $network, 'mobile' => Phone::clean($mobile), 'status' => 'requested',
        ]);

        try {
            SpesoClient::make()->requestCollection($orderId, $mobile, $network, $invoice->payable, "USTED Alumni dues {$invoice->period_label}");
        } catch (Throwable $e) {
            PaymentAttempt::markSendFailed($log, $e);
            throw $e;
        }
        $log->update(['status' => 'awaiting']);

        $invoice->update([
            'status' => 'awaiting', 'payment_order_id' => $orderId, 'payment_attempts' => $attempt,
            'payment_network' => $network, 'payment_mobile' => Phone::clean($mobile), 'payment_requested_at' => now(),
        ]);
    }

    /**
     * Ask Speso about the invoice and act on the answer.
     *
     * @return string paid|pending|awaiting|mismatch|unreachable|none
     */
    public function verify(DuesInvoice $invoice): string
    {
        $invoice->refresh();
        if ($invoice->status === 'paid') {
            return 'paid';
        }
        if (! $invoice->payment_order_id) {
            return 'none';
        }

        try {
            $r = SpesoClient::make()->getCollection($invoice->payment_order_id);
        } catch (Throwable $e) {
            report($e);

            return 'unreachable';
        }

        return $this->apply($invoice, (string) ($r['status'] ?? ''), $r['amount'] ?? null, $r['speso_reference'] ?? null, $r['network'] ?? null);
    }

    public function apply(DuesInvoice $invoice, string $status, mixed $amount, ?string $reference, ?string $network): string
    {
        $invoice->refresh();

        if ($status === 'completed') {
            if ($invoice->status !== 'paid' && $amount !== null && bccomp((string) $amount, number_format($invoice->payable, 2, '.', ''), 2) !== 0) {
                Log::warning('Speso dues amount mismatch; left for manual review', ['invoice' => $invoice->reference, 'expected' => $invoice->payable, 'received' => $amount]);
                PaymentAttempt::resolve($invoice->payment_order_id, 'review', $reference, null, 'Amount received differs from the amount due; the dues office will review it.');

                return 'mismatch';
            }
            $this->settle($invoice, $reference, $network);
            PaymentAttempt::resolve($invoice->payment_order_id, 'completed', $reference, $invoice->fresh()->member_payment_id);

            return 'paid';
        }

        if ($status === 'failed') {
            PaymentAttempt::resolve($invoice->payment_order_id, 'failed', $reference, null, 'Declined, cancelled or insufficient balance. Nothing was charged.');
            DB::transaction(function () use ($invoice) {
                $row = DuesInvoice::lockForUpdate()->find($invoice->id);
                if ($row->status === 'awaiting') {
                    $row->update(['status' => 'pending']);   // the member can simply try again from the same link
                }
            });

            return $invoice->fresh()->status === 'paid' ? 'paid' : 'pending';
        }

        return 'awaiting';
    }

    /** Record the money once. Returns true only for the call that actually recorded it. */
    private function settle(DuesInvoice $invoice, ?string $reference, ?string $network): bool
    {
        $payment = null;
        $first = DB::transaction(function () use ($invoice, $reference, $network, &$payment) {
            $row = DuesInvoice::lockForUpdate()->find($invoice->id);
            if ($row->status === 'paid') {
                return false;
            }

            $payment = MemberPayment::create([
                'member_id' => $row->member_id,
                'recorded_by' => null,
                'payment_reference' => 'DUES-' . $row->reference,
                'payment_type' => 'alumni_dues',
                'amount' => $row->payable,
                'payment_date' => today(),
                'payment_method' => 'mobile_money',
                'receipt_number' => MemberPayment::generateReceiptNumber(),
                'invoice_number' => MemberPayment::generateInvoiceNumber(),
                'description' => "Alumni dues {$row->period_label}" . ($reference ? " (Speso {$reference})" : ''),
                'transaction_id' => $reference,
                'status' => 'confirmed',
            ]);

            $row->update([
                'status' => 'paid', 'paid_at' => now(), 'payment_reference' => $reference ?: $row->payment_reference,
                'payment_network' => $network && strlen($network) <= 4 ? $network : $row->payment_network, 'member_payment_id' => $payment->id,
            ]);
            Member::whereKey($row->member_id)->update(['total_dues_paid' => DB::raw('COALESCE(total_dues_paid,0) + ' . (float) $row->amount), 'last_dues_payment' => today()]);

            return true;
        });

        if ($first) {
            $this->activateIfNeeded($invoice);
            try {
                $m = $invoice->member()->first();
                if ($m && filled($m->phone)) {
                    $this->sms->sendSMS($m->phone, "Dear {$m->first_name}, we received your alumni dues ({$invoice->period_label}) of GHS "
                        . number_format($invoice->payable, 2) . ". Receipt {$payment->receipt_number}."
                        . ($invoice->plan?->is_activation ? ' Your account is now active.' : '') . ' Thank you! - USTED Alumni');
                    $payment->update(['sms_sent' => true, 'sms_sent_at' => now()]);
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $first;
    }

    /**
     * Use the member's dues credit on an invoice. Returns true when the invoice ended up fully paid by credit.
     * Only invoices still `pending` are touched: one with a prompt in flight already has its cash amount fixed.
     */
    public function applyCredit(DuesInvoice $invoice): bool
    {
        $result = DB::transaction(function () use ($invoice) {
            $row = DuesInvoice::lockForUpdate()->find($invoice->id);
            $member = Member::lockForUpdate()->find($row->member_id);
            if ($row->status !== 'pending' || (float) $member->dues_credit <= 0 || $row->payable <= 0) {
                return null;
            }

            $use = min((float) $member->dues_credit, $row->payable);
            $balance = round((float) $member->dues_credit - $use, 2);
            $member->update(['dues_credit' => $balance]);
            $row->credit_applied = round((float) $row->credit_applied + $use, 2);
            $full = $row->payable <= 0;
            if ($full) {
                $row->status = 'paid';
                $row->paid_at = now();
                $row->payment_reference = 'DUES-CREDIT';
            }
            $row->save();
            \App\Models\DuesCreditEntry::create([
                'member_id' => $member->id, 'type' => 'applied', 'amount' => -$use, 'balance_after' => $balance,
                'dues_invoice_id' => $row->id, 'note' => "Applied to {$row->period_label}",
            ]);
            if ($full) {
                Member::whereKey($member->id)->update(['total_dues_paid' => DB::raw('COALESCE(total_dues_paid,0) + ' . (float) $row->amount), 'last_dues_payment' => today()]);
            }

            return ['used' => $use, 'balance' => $balance, 'full' => $full];
        });

        if (! $result) {
            return false;
        }
        $invoice->refresh();
        if ($result['full']) {
            $this->activateIfNeeded($invoice);
        }

        try {
            $m = $invoice->member()->first();
            if ($m && filled($m->phone) && $m->receive_sms !== false) {
                $msg = $result['full']
                    ? "Dear {$m->first_name}, your alumni dues ({$invoice->period_label}) of GHS " . number_format((float) $invoice->amount, 2) . " were paid from your advance dues credit. Remaining credit: GHS " . number_format($result['balance'], 2) . ". Thank you! - USTED Alumni"
                    : "Dear {$m->first_name}, GHS " . number_format($result['used'], 2) . " of your advance dues credit was applied to your alumni dues ({$invoice->period_label}). Balance to pay: GHS " . number_format($invoice->payable, 2) . ".";
                $this->sms->sendSMS($m->phone, $msg);
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $result['full'];
    }

    /** After a top-up, put the new credit toward the member's open invoices, oldest first. */
    public function applyCreditToOutstanding(Member $member): void
    {
        DuesInvoice::where('member_id', $member->id)->where('status', 'pending')->orderBy('id')->get()
            ->each(fn (DuesInvoice $i) => $this->applyCredit($i));
    }
}
