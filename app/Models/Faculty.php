<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'dean',
        'contact_email',
        'contact_phone',
        'campus',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    // Relationships
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'faculty_id');
    }

    // Legacy relationship (deprecated)
    public function membersByName()
    {
        return $this->hasMany(Member::class, 'faculty', 'name');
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

    public function getDepartmentCount()
    {
        return $this->departments()->active()->count();
    }
}
