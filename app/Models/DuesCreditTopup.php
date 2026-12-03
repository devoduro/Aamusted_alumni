<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DuesCreditTopup extends Model
{
    protected $fillable = ['member_id', 'reference', 'amount', 'status', 'payment_order_id', 'payment_network', 'payment_mobile', 'payment_reference', 'payment_requested_at', 'completed_at', 'member_payment_id'];

    protected $casts = ['amount' => 'decimal:2', 'payment_requested_at' => 'datetime', 'completed_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(fn (self $t) => $t->reference = $t->reference ?: strtoupper(Str::random(20)));
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
