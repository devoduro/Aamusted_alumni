<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hall extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type', // 'hall' or 'hostel'
        'gender', // 'male', 'female', 'mixed'
        'capacity',
        'current_occupancy',
        'location',
        'description',
        'facilities',
        'year_established',
        'hall_master_name',
        'hall_master_contact',
        'is_active',
        'photo_path',
        'notes'
    ];

    protected $casts = [
        'facilities' => 'array',
        'year_established' => 'integer',
        'capacity' => 'integer',
        'current_occupancy' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get all alumni who resided in this hall
     */
    public function alumni()
    {
        return $this->hasMany(Member::class, 'hall_residence', 'name');
    }

    /**
     * Get active alumni who resided in this hall
     */
    public function activeAlumni()
    {
        return $this->hasMany(Member::class, 'hall_residence', 'name')
                    ->where('is_active', true)
                    ->where('alumni_status', 'verified');
    }

    /**
     * Scope for active halls
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for halls by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for halls by gender
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Get occupancy percentage
     */
    public function getOccupancyPercentageAttribute()
    {
        if ($this->capacity == 0) {
            return 0;
        }
        return round(($this->current_occupancy / $this->capacity) * 100, 2);
    }

    /**
     * Get available spaces
     */
    public function getAvailableSpacesAttribute()
    {
        return max(0, $this->capacity - $this->current_occupancy);
    }

    /**
     * Get hall type display name
     */
    public function getTypeDisplayAttribute()
    {
        return ucfirst($this->type);
    }

    /**
     * Get gender display name
     */
    public function getGenderDisplayAttribute()
    {
        return ucfirst($this->gender);
    }

    /**
     * Boot method to handle model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hall) {
            if (empty($hall->current_occupancy)) {
                $hall->current_occupancy = 0;
            }
        });
    }

    /**
     * Hall names for dropdowns: the managed Halls list plus any name already saved on a member
     * (so older records and a member's current hall never disappear from the list).
     */
    public static function options(?string $current = null)
    {
        return static::where('is_active', true)->pluck('name')
            ->merge(Member::whereNotNull('hall_residence')->where('hall_residence', '!=', '')->distinct()->pluck('hall_residence'))
            ->when($current, fn ($c) => $c->push($current))
            ->unique()->sort()->values();
    }
}
