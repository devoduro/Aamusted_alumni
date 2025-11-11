<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumniContribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'contributor_name',
        'contributor_email',
        'contributor_phone',
        'reference_number',
        'contribution_type',
        'amount',
        'currency',
        'payment_method',
        'transaction_id',
        'status',
        'purpose',
        'message',
        'is_anonymous',
        'receipt_sent',
        'receipt_sent_at',
        'receipt_number',
        'payment_details',
        'payment_date',
        'processed_by',
        'processed_at',
        'admin_notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'receipt_sent' => 'boolean',
        'payment_details' => 'array',
        'payment_date' => 'datetime',
        'receipt_sent_at' => 'datetime',
        'processed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Generate unique reference number
     */
    public static function generateReferenceNumber(): string
    {
        return 'CONT-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }

    /**
     * Generate receipt number
     */
    public static function generateReceiptNumber(): string
    {
        return 'RCP-' . strtoupper(uniqid()) . '-' . date('Ymd');
    }

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('contribution_type', $type);
    }

    public function scopeByMember($query, $memberId)
    {
        return $query->where('member_id', $memberId);
    }

    public function scopePublic($query)
    {
        return $query->where('is_anonymous', false);
    }

    // Methods
    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'payment_date' => now(),
            'processed_at' => now(),
            'processed_by' => auth()->id()
        ]);
    }

    public function sendReceipt()
    {
        $this->update([
            'receipt_sent' => true,
            'receipt_sent_at' => now(),
            'receipt_number' => self::generateReceiptNumber()
        ]);
    }

    public function getFormattedAmountAttribute()
    {
        return $this->currency . ' ' . number_format($this->amount, 2);
    }

    public function getContributionTypeNameAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->contribution_type));
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'green',
            'processing' => 'blue',
            'pending' => 'yellow',
            'failed' => 'red',
            'refunded' => 'gray',
            default => 'gray'
        };
    }
}
