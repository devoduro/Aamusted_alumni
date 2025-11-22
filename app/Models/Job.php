<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'job_postings';

    protected $fillable = [
        'title',
        'company',
        'company_logo',
        'job_flyer',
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
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_remote' => 'boolean',
        'requirements' => 'array',
        'department_preference' => 'array',
        'graduation_year_preference' => 'array'
    ];

    protected $dates = [
        'application_deadline',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    // Relationships
    public function postedBy()
    {
        return $this->belongsTo(Member::class, 'posted_by');
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class, 'job_posting_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRemote($query)
    {
        return $query->where('is_remote', true);
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }

    public function scopeByJobType($query, $type)
    {
        return $query->where('job_type', $type);
    }

    public function scopeByExperienceLevel($query, $level)
    {
        return $query->where('experience_level', $level);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('company', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFormattedSalaryAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return "{$this->currency} " . number_format($this->salary_min) . " - " . number_format($this->salary_max);
        } elseif ($this->salary_min) {
            return "{$this->currency} " . number_format($this->salary_min) . "+";
        }
        return 'Salary not specified';
    }

    public function getIsExpiredAttribute()
    {
        return $this->application_deadline && $this->application_deadline->isPast();
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->application_deadline) {
            return (int) $this->application_deadline->diffInDays(now());
        }
        return null;
    }

    public function getExcerptAttribute()
    {
        return \Str::limit(strip_tags($this->description), 150);
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function incrementApplications()
    {
        $this->increment('applications_count');
    }
}
