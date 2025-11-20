<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicProgram extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'department_id',
        'degree_type',
        'duration_years',
        'description',
        'is_active'
    ];

    protected $casts = [
        'duration_years' => 'integer',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'academic_program_id');
    }

    // Legacy relationship (deprecated)
    public function membersByName()
    {
        return $this->hasMany(Member::class, 'program', 'name');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDegreeType($query, $type)
    {
        return $query->where('degree_type', $type);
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
}
