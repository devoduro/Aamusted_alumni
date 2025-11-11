<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'company',
        'industry',
        'location',
        'job_type',
        'experience_level',
        'salary_range',
        'description',
        'requirements',
        'application_deadline',
        'application_url',
        'contact_email',
        'posted_by',
        'is_active',
        'is_featured',
        'is_remote',
        'department_preference',
        'graduation_year_preference'
    ];

    protected $casts = [
        'application_deadline' => 'date',
        'requirements' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_remote' => 'boolean',
        'department_preference' => 'array',
        'graduation_year_preference' => 'array'
    ];

    // Relationships
    public function poster()
    {
        return $this->belongsTo(Member::class, 'posted_by');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('application_deadline', '>=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByJobType($query, $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeByExperienceLevel($query, $level)
    {
        return $query->where('experience_level', $level);
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }

    // Methods
    public function isExpired()
    {
        return $this->application_deadline < now();
    }

    public function getApplicationCount()
    {
        return $this->applications()->count();
    }

    public function canApply(Member $member)
    {
        if (!$this->is_active || $this->isExpired()) {
            return false;
        }

        // Check if already applied
        if ($this->applications()->where('applicant_id', $member->id)->exists()) {
            return false;
        }

        return true;
    }
}
