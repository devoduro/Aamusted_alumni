<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'faculty_id',
        'description',
        'head_of_department',
        'contact_email',
        'contact_phone',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'department_id');
    }

    public function programs()
    {
        return $this->hasMany(AcademicProgram::class);
    }

    // Legacy relationship (deprecated)
    public function membersByName()
    {
        return $this->hasMany(Member::class, 'department', 'name');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Methods
    public function getAlumniCount()
    {
        return $this->members()->verified()->count();
    }

    public function getAlumniByYear($year)
    {
        return $this->members()->byGraduationYear($year)->verified()->count();
    }

    public function getRecentGraduates($years = 5)
    {
        $startYear = now()->year - $years;
        return $this->members()
                   ->where('graduation_year', '>=', $startYear)
                   ->verified()
                   ->get();
    }
}
