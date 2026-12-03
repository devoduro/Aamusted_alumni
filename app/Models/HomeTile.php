<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeTile extends Model
{
    protected $fillable = ['title', 'url', 'image_path', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}
