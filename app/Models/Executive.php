<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Executive extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'position',
        'phone',
        'email',
        'photo_path',
        'bio',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * Get the executive's full name
     */
    public function getFullNameAttribute()
    {
        $name = trim($this->first_name . ' ' . $this->last_name);
        return $this->title ? $this->title . ' ' . $name : $name;
    }

    /**
     * Scope to get only active executives
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }
}
