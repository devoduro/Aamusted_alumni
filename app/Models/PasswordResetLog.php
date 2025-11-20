<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;

class PasswordResetLog extends Model
{
    use HasFactory;

    protected $table = 'password_resets_log';

    protected $fillable = [
        'member_id',
        'reset_by',
        'reset_type',
        'new_password_plain',
        'notification_method',
        'email_sent',
        'sms_sent',
        'email_sent_at',
        'sms_sent_at',
        'notes'
    ];

    protected $casts = [
        'email_sent' => 'boolean',
        'sms_sent' => 'boolean',
        'email_sent_at' => 'datetime',
        'sms_sent_at' => 'datetime',
    ];

    // Relationships
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function resetBy()
    {
        return $this->belongsTo(Member::class, 'reset_by');
    }
}
