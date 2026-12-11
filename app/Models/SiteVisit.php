<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['member_id', 'user_id', 'visitor', 'ip_address', 'user_agent', 'path', 'route_name', 'referrer'];

    protected $casts = ['created_at' => 'datetime'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Member, Admin/Staff or Guest. */
    public function getVisitorTypeAttribute(): string
    {
        return $this->member_id ? 'Member' : ($this->user_id ? 'Staff' : 'Guest');
    }

    /** Rough device/browser label from the user agent, for a quick read in the table. */
    public function getDeviceAttribute(): string
    {
        $ua = (string) $this->user_agent;
        $device = preg_match('/Mobile|Android|iPhone/i', $ua) ? 'Phone' : (preg_match('/iPad|Tablet/i', $ua) ? 'Tablet' : 'Computer');
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') => 'Opera',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            $ua === '' => 'Unknown',
            default => 'Other',
        };

        return "{$device} · {$browser}";
    }
}
