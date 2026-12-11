<?php

namespace App\Console\Commands;

use App\Models\DuesCreditTopup;
use App\Models\DuesInvoice;
use App\Models\PaymentAttempt;
use Illuminate\Console\Command;

/**
 * One-off: add the latest online try of every invoice/top-up from before payment_attempts existed.
 * Earlier tries on the same invoice were never stored, so only the last one per invoice can be recovered. Safe to re-run.
 */
class BackfillPaymentAttempts extends Command
{
    protected $signature = 'payments:backfill-attempts';

    protected $description = 'Create payment history rows for Speso payments made before attempts were logged';

    public function handle(): int
    {
        $known = PaymentAttempt::pluck('order_id')->flip();
        $added = 0;

        DuesInvoice::with('plan:id,name')->whereNotNull('payment_order_id')->orderBy('id')->each(function (DuesInvoice $i) use ($known, &$added) {
            if ($known->has($i->payment_order_id)) {
                return;
            }
            [$status, $reason] = match ($i->status) {
                'paid' => ['completed', null],
                'awaiting' => ['awaiting', null],
                default => ['expired', 'Not completed (recorded before detailed payment history was kept).'],
            };
            $this->add([
                'member_id' => $i->member_id, 'kind' => 'dues', 'dues_invoice_id' => $i->id, 'order_id' => $i->payment_order_id,
                'description' => trim(($i->plan?->name ?? 'Alumni dues') . ' ' . $i->period_label), 'amount' => $i->payable ?: $i->amount,
                'network' => $i->payment_network, 'mobile' => $i->payment_mobile, 'status' => $status, 'failure_reason' => $reason,
                'speso_reference' => $i->status === 'paid' && $i->payment_reference !== 'DUES-CREDIT' ? $i->payment_reference : null,
                'member_payment_id' => $i->member_payment_id, 'completed_at' => $i->status === 'paid' ? $i->paid_at : null,
            ], $i->payment_requested_at ?? $i->updated_at);
            $added++;
        });

        DuesCreditTopup::whereNotNull('payment_order_id')->orderBy('id')->each(function (DuesCreditTopup $t) use ($known, &$added) {
            if ($known->has($t->payment_order_id)) {
                return;
            }
            [$status, $reason] = match ($t->status) {
                'completed' => ['completed', null],
                'awaiting' => ['awaiting', null],
                default => ['failed', 'Declined, cancelled or not approved in time. Nothing was charged.'],
            };
            $this->add([
                'member_id' => $t->member_id, 'kind' => 'advance', 'dues_credit_topup_id' => $t->id, 'order_id' => $t->payment_order_id,
                'description' => 'Dues paid in advance', 'amount' => $t->amount, 'network' => $t->payment_network, 'mobile' => $t->payment_mobile,
                'status' => $status, 'failure_reason' => $reason, 'speso_reference' => $t->payment_reference,
                'member_payment_id' => $t->member_payment_id, 'completed_at' => $t->completed_at,
            ], $t->payment_requested_at ?? $t->created_at);
            $added++;
        });

        $this->info("Added {$added} payment history rows.");

        return self::SUCCESS;
    }

    private function add(array $attrs, $when): void
    {
        $a = new PaymentAttempt($attrs);
        $a->created_at = $when ?? now();
        $a->updated_at = now();
        $a->save();
    }
}
