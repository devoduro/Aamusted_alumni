<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mentorship extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'mentor_id',
        'mentee_id',
        'status',
        'start_date',
        'end_date',
        'goals',
        'notes',
        'rating_mentor',
        'rating_mentee',
        'feedback_mentor',
        'feedback_mentee'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'goals' => 'array',
        'rating_mentor' => 'integer',
        'rating_mentee' => 'integer'
    ];

    // Relationships
    public function mentor()
    {
        return $this->belongsTo(Member::class, 'mentor_id');
    }

    public function mentee()
    {
        return $this->belongsTo(Member::class, 'mentee_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Methods
    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function getDurationInMonths()
    {
        if (!$this->start_date) {
            return 0;
        }

        $endDate = $this->end_date ?? now();
        return $this->start_date->diffInMonths($endDate);
    }

    public function markAsCompleted()
    {
        $this->update([
            'status' => 'completed',
            'end_date' => now()
        ]);
    }

    public function activate()
    {
        $this->update([
            'status' => 'active',
            'start_date' => now()
        ]);
    }

    /**
     * Get goals as array, handling cases where it might be stored as string
     */
    public function getGoalsArray()
    {
        if (is_array($this->goals)) {
            return $this->goals;
        }
        
        if (is_string($this->goals)) {
            $decoded = json_decode($this->goals, true);
            return is_array($decoded) ? $decoded : [];
        }
        
        return [];
    }

    /**
     * Check if mentorship has goals
     */
    public function hasGoals()
    {
        $goals = $this->getGoalsArray();
        return count($goals) > 0;
    }
}
