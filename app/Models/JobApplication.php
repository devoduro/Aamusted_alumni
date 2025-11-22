<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'job_posting_id',
        'applicant_id',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'cover_letter',
        'resume_path',
        'portfolio_url',
        'years_of_experience',
        'skills',
        'status',
        'admin_notes',
        'reviewed_at',
        'reviewed_by',
        'notes'
    ];

    protected $casts = [
        'skills' => 'array',
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function job()
    {
        return $this->belongsTo(Job::class, 'job_posting_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'applicant_id');
    }

    public function applicant()
    {
        return $this->belongsTo(Member::class, 'applicant_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Methods
    public function markAsReviewed()
    {
        $this->update([
            'status' => 'reviewed',
            'reviewed_at' => now()
        ]);
    }

    public function shortlist()
    {
        $this->update([
            'status' => 'shortlisted',
            'reviewed_at' => now()
        ]);
    }

    public function reject($notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'notes' => $notes
        ]);
    }
}
