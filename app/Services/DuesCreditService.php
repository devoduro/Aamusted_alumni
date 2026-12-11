<?php

namespace App\Services;

use App\Models\DuesCreditEntry;
use App\Models\DuesCreditTopup;
use App\Models\Member;
use App\Models\MemberPayment;
use App\Models\PaymentAttempt;
use App\Support\Phone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Members paying alumni dues ahead of time. The money is collected through Speso like any dues payment;
 * once confirmed it becomes dues credit on the member, and every new dues invoice draws from that credit
 * first (see DuesService::applyCredit). Whatever is left carries forward to the next invoice.
 */
class DuesCreditService
{
    public const ORDER_PREFIX = 'DUESCR-';

    public function __construct(private DuesService $dues, private MNotifyService $sms) {}

    public static function isTopupOrder(?string $orderId): bool
    {
        return $orderId !== null && str_starts_with($orderId, self::ORDER_PREFIX);
    }

    /** Send the MoMo prompt for a top-up. Throws if Speso refuses, leaving no record behind. */
    public function request(Member $member, float $amount, string $mobile, string $network): DuesCreditTopup
    {
        $topup = DuesCreditTopup::create(['member_id' => $member->id, 'amount' => round($amount, 2), 'status' => 'awaiting']);
        $orderId = self::ORDER_PREFIX . $topup->reference;
        $log = PaymentAttempt::create([
            'member_id' => $member->id, 'kind' => 'advance', 'dues_credit_topup_id' => $topup->id, 'order_id' => $orderId,
            'description' => 'Dues paid in advance', 'amount' => $topup->amount, 'network' => $network, 'mobile' => Phone::clean($mobile), 'status' => 'requested',
        ]);

        try {
            SpesoClient::make()->requestCollection($orderId, $mobile, $network, (float) $topup->amount, 'USTED Alumni dues payment');
        } catch (Throwable $e) {
            PaymentAttempt::markSendFailed($log, $e);   // the attempt stays in the member's history; the top-up itself is dropped
            $log->update(['dues_credit_topup_id' => null]);
            $topup->delete();
            throw $e;
        }
        $log->update(['status' => 'awaiting']);

        $topup->update(['payment_order_id' => $orderId, 'payment_network' => $network, 'payment_mobile' => Phone::clean($mobile), 'payment_requested_at' => now()]);

        return $topup;
    }

    /** Ask Speso and act on the answer. Returns awaiting|completed|failed|mismatch|unreachable. */
    public function verify(DuesCreditTopup $topup): string
    {
        $topup->refresh();
        if ($topup->status !== 'awaiting') {
            return $topup->status;
        }
        try {
            $r = SpesoClient::make()->getCollection($topup->payment_order_id);
        } catch (Throwable $e) {
            report($e);

            return 'unreachable';
        }

        return $this->apply($topup, (string) ($r['status'] ?? ''), $r['amount'] ?? null, $r['speso_reference'] ?? null, $r['network'] ?? null);
    }

    public function apply(DuesCreditTopup $topup, string $status, mixed $amount, ?string $reference, ?string $network): string
    {
        $topup->refresh();

        if ($status === 'failed') {
            if ($topup->status === 'awaiting') {
                $topup->update(['status' => 'failed']);
                PaymentAttempt::resolve($topup->payment_order_id, 'failed', $reference, null, 'Declined, cancelled or insufficient balance. Nothing was charged.');
            }

            return $topup->fresh()->status;
        }
        if ($status !== 'completed') {
            return $topup->status;
        }
        if ($topup->status === 'awaiting' && $amount !== null && bccomp((string) $amount, number_format((float) $topup->amount, 2, '.', ''), 2) !== 0) {
            Log::warning('Speso dues top-up amount mismatch; left for manual review', ['topup' => $topup->reference, 'expected' => $topup->amount, 'received' => $amount]);
            PaymentAttempt::resolve($topup->payment_order_id, 'review', $reference, null, 'Amount received differs from the amount requested; the dues office will review it.');

            return 'mismatch';
        }

        $balance = null;
        $first = DB::transaction(function () use ($topup, $reference, $network, &$balance) {
            $row = DuesCreditTopup::lockForUpdate()->find($topup->id);
            if ($row->status === 'completed') {
                return false;
            }
            $member = Member::lockForUpdate()->find($row->member_id);

            // The cash came in now, so the finance record is created now; applying it to invoices later adds no second record.
            $payment = MemberPayment::create([
                'member_id' => $member->id, 'recorded_by' => null, 'payment_reference' => 'DUESCR-' . $row->reference,
                'payment_type' => 'alumni_dues', 'amount' => $row->amount, 'payment_date' => today(), 'payment_method' => 'mobile_money',
                'receipt_number' => MemberPayment::generateReceiptNumber(), 'invoice_number' => MemberPayment::generateInvoiceNumber(),
                'description' => 'Alumni dues paid in advance' . ($reference ? " (Speso {$reference})" : ''), 'transaction_id' => $reference, 'status' => 'confirmed',
            ]);
            $balance = round((float) $member->dues_credit + (float) $row->amount, 2);
            $member->update(['dues_credit' => $balance, 'last_dues_payment' => today()]);
            DuesCreditEntry::create(['member_id' => $member->id, 'type' => 'topup', 'amount' => $row->amount, 'balance_after' => $balance, 'dues_credit_topup_id' => $row->id, 'note' => 'Dues paid in advance']);
            $row->update([
                'status' => 'completed', 'completed_at' => now(), 'payment_reference' => $reference,
                'payment_network' => $network && strlen($network) <= 4 ? $network : $row->payment_network, 'member_payment_id' => $payment->id,
            ]);

            return true;
        });

        PaymentAttempt::resolve($topup->payment_order_id, 'completed', $reference, $topup->fresh()->member_payment_id);

        if ($first) {
            $member = $topup->member()->first();
            // Settle anything already billed, then tell the member what is left.
            $this->dues->applyCreditToOutstanding($member);
            try {
                $member->refresh();
                if (filled($member->phone)) {
                    $this->sms->sendSMS($member->phone, "Dear {$member->first_name}, we received GHS " . number_format((float) $topup->amount, 2)
                        . " towards your alumni dues. Your dues credit is GHS " . number_format((float) $member->dues_credit, 2) . " and will be used for your next dues. Thank you! - USTED Alumni");
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return 'completed';
    }
}
