<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class DuesPlan extends Model
{
    public const FREQUENCIES = ['monthly' => 'Every month', 'quarterly' => 'Every quarter (3 months)', 'biannual' => 'Every 6 months', 'annual' => 'Once a year'];
    private const MONTHS = ['monthly' => 1, 'quarterly' => 3, 'biannual' => 6, 'annual' => 12];

    protected $fillable = ['name', 'description', 'amount', 'cycle', 'reminder_frequency', 'send_email', 'send_sms', 'audience', 'is_active', 'is_activation', 'next_send_on', 'last_sent_at', 'created_by'];

    protected $casts = ['amount' => 'decimal:2', 'send_email' => 'boolean', 'send_sms' => 'boolean', 'is_active' => 'boolean', 'is_activation' => 'boolean', 'next_send_on' => 'date', 'last_sent_at' => 'datetime'];

    /**
     * The yearly dues every member pays to activate their account. It is never sent in bulk (inactive plan):
     * the invoice is created for a member when they register or choose to activate.
     */
    public static function activation(): self
    {
        return static::firstOrCreate(['is_activation' => true], [
            'name' => config('dues.activation_plan_name'), 'description' => 'Annual dues to activate your alumni account',
            'amount' => config('dues.activation_fee'), 'cycle' => 'yearly', 'reminder_frequency' => 'annual',
            'send_email' => false, 'send_sms' => false, 'audience' => 'all', 'is_active' => false,
        ]);
    }

    /** What activating an account costs right now: the activation plan's amount, which admins can change on the Dues page. */
    public static function activationFee(): float
    {
        return (float) static::activation()->amount;
    }

    public function invoices()
    {
        return $this->hasMany(DuesInvoice::class);
    }

    public function monthsBetweenSends(): int
    {
        return self::MONTHS[$this->reminder_frequency] ?? 12;
    }

    public function followingSendDate(?Carbon $from = null): Carbon
    {
        return ($from ?? now())->copy()->startOfDay()->addMonthsNoOverflow($this->monthsBetweenSends());
    }

    /** "December 2026" for monthly plans, "2026" for yearly ones. */
    public function periodLabel(?Carbon $at = null): string
    {
        $at ??= now();

        return $this->cycle === 'monthly' ? $at->format('F Y') : $at->format('Y');
    }

    public function scopeDue($query)
    {
        return $query->where('is_active', true)->whereNotNull('next_send_on')->whereDate('next_send_on', '<=', today());
    }
}
