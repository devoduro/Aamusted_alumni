<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Throwable;

/** One mobile money prompt and its outcome. Written alongside the invoice/top-up, never instead of it. */
class PaymentAttempt extends Model
{
    public const LABELS = [
        'requested' => 'Sending prompt',
        'awaiting' => 'Waiting for approval',
        'completed' => 'Successful',
        'failed' => 'Failed',
        'expired' => 'Not completed',
        'review' => 'Under review',
    ];

    protected $fillable = ['member_id', 'kind', 'dues_invoice_id', 'dues_credit_topup_id', 'order_id', 'description', 'amount', 'network', 'mobile',
        'status', 'failure_reason', 'speso_reference', 'member_payment_id', 'completed_at'];

    protected $casts = ['amount' => 'decimal:2', 'completed_at' => 'datetime'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function payment()
    {
        return $this->belongsTo(MemberPayment::class, 'member_payment_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::LABELS[$this->status] ?? ucfirst($this->status);
    }

    /** The prompt could not be sent at all. Keeps the reason in words a member understands. */
    public static function markSendFailed(?self $attempt, Throwable $e): void
    {
        if (! $attempt) {
            return;
        }
        $msg = $e->getMessage();
        $reason = match (true) {
            str_contains($msg, 'connect to payment provider') => 'Mobile money service was not responding. Nothing was charged.',
            str_contains($msg, 'not whitelisted'), str_contains($msg, 'API key') => 'Online payment was unavailable. Nothing was charged.',
            default => 'Prompt could not be sent: ' . mb_substr($msg, 0, 150),
        };
        $attempt->update(['status' => 'failed', 'failure_reason' => $reason]);
    }

    /**
     * Record Speso's verdict (completed | failed | review) for an order.
     * A success is final; a failure or expiry is only replaced by a late success.
     */
    public static function resolve(?string $orderId, string $status, ?string $reference = null, ?int $paymentId = null, ?string $reason = null): void
    {
        $attempt = $orderId ? self::where('order_id', $orderId)->first() : null;
        if (! $attempt || $attempt->status === 'completed') {
            return;
        }
        if (in_array($attempt->status, ['failed', 'expired'], true) && $status !== 'completed') {
            return;
        }

        $attempt->update($status === 'completed'
            ? ['status' => 'completed', 'completed_at' => now(), 'failure_reason' => null,
                'speso_reference' => $reference ?? $attempt->speso_reference, 'member_payment_id' => $paymentId ?? $attempt->member_payment_id]
            : ['status' => $status, 'failure_reason' => $reason, 'speso_reference' => $reference ?? $attempt->speso_reference]);
    }

    /** A prompt nobody answered, or one replaced by a newer try. */
    public static function expire(?string $orderId, string $reason = 'The prompt was not approved in time.'): void
    {
        if ($orderId) {
            self::where('order_id', $orderId)->whereIn('status', ['requested', 'awaiting'])->update(['status' => 'expired', 'failure_reason' => $reason]);
        }
    }
}
