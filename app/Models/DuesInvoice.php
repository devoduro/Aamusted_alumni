<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class DuesInvoice extends Model
{
    protected $fillable = ['reference', 'member_id', 'dues_plan_id', 'amount', 'period_label', 'due_date', 'status', 'payment_order_id', 'payment_attempts',
        'payment_network', 'payment_mobile', 'payment_reference', 'payment_requested_at', 'paid_at', 'member_payment_id', 'last_sent_at', 'send_count', 'last_error', 'credit_applied'];

    protected $casts = ['amount' => 'decimal:2', 'credit_applied' => 'decimal:2', 'due_date' => 'date', 'payment_requested_at' => 'datetime', 'paid_at' => 'datetime', 'last_sent_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (self $i) {
            $i->reference = $i->reference ?: strtoupper(Str::random(20));
        });
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    /** What the member still has to pay in cash after any dues credit was applied. */
    public function getPayableAttribute(): float
    {
        return max(round((float) $this->amount - (float) $this->credit_applied, 2), 0);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function plan()
    {
        return $this->belongsTo(DuesPlan::class, 'dues_plan_id');
    }

    /** The link members receive. Signed so references cannot be guessed or tampered with. */
    public function payUrl(): string
    {
        return URL::signedRoute('dues.pay', ['invoice' => $this->reference]);
    }

    public function scopeOutstanding($query)
    {
        return $query->whereIn('status', ['pending', 'awaiting']);
    }
}
