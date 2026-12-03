<?php

namespace App\Services;

use App\Models\SmsCredit;
use App\Models\SmsCreditTransaction;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * SMS credits are bought through one open-amount Speso payment link per user; the payer chooses the amount.
 * Speso calls our webhook for each payment, and we turn the cedis into credits exactly once per payment.
 */
class SmsCreditService
{
    public const ORDER_PREFIX = 'SMSTOPUP-';

    public static function orderIdFor(int $userId): string
    {
        return self::ORDER_PREFIX . $userId;
    }

    public static function isTopupOrder(?string $orderId): bool
    {
        return $orderId !== null && str_starts_with($orderId, self::ORDER_PREFIX);
    }

    public static function creditsFor(float $amount): int
    {
        return (int) floor($amount * (float) config('services.speso.credits_per_ghs', 10));
    }

    /** The user's purchase link (created on first use). */
    public function link(int $userId, ?string $redirectUrl = null): array
    {
        return SpesoClient::make()->ensurePaymentLink(
            self::orderIdFor($userId), 'USTED Alumni SMS credits',
            'Pay any amount to top up SMS credits. ' . config('services.speso.credits_per_ghs', 10) . ' credits per GHS 1.', $redirectUrl
        );
    }

    /** Handle a payment-link callback. @return string completed|duplicate|failed|ignored|unknown_user */
    public function recordPayment(string $orderId, string $speso, string $status, float $amount): string
    {
        if ($status !== 'completed') {
            return $status === 'failed' ? 'failed' : 'ignored';
        }
        $userId = (int) substr($orderId, strlen(self::ORDER_PREFIX));
        if ($userId < 1 || ! \App\Models\User::whereKey($userId)->exists()) {
            Log::warning('Speso top-up for an unknown user', ['order_id' => $orderId, 'speso_reference' => $speso]);

            return 'unknown_user';
        }
        $credits = self::creditsFor($amount);
        if ($credits < 1) {
            return 'ignored';
        }

        try {
            DB::transaction(function () use ($userId, $speso, $amount, $credits) {
                // payment_order_id is unique, so a repeated callback for the same payment cannot credit twice.
                SmsCreditTransaction::create([
                    'user_id' => $userId, 'type' => 'purchase', 'credits' => $credits, 'amount' => $amount,
                    'description' => "Purchased {$credits} SMS credits (GHS " . number_format($amount, 2) . ')',
                    'status' => 'completed', 'payment_order_id' => $speso, 'speso_reference' => $speso,
                ]);
                SmsCredit::getOrCreateForUser($userId)->increment('credits', $credits);
            });
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'payment_order_id') || str_contains(strtolower($e->getMessage()), 'unique') || str_contains($e->getMessage(), 'Duplicate')) {
                return 'duplicate';
            }
            throw $e;
        }

        return 'completed';
    }
}
