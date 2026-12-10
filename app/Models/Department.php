<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Department extends Model
{
    protected $fillable = ['name', 'slug', 'tagline', 'description', 'curriculum', 'career_opportunities', 'image_path', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Storage::url($this->image_path);
    }

    public function posters()
    {
        return $this->hasMany(DepartmentPoster::class)->orderBy('sort_order');
    }

    public function activePosters()
    {
        return $this->hasMany(DepartmentPoster::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function achievements()
    {
        return $this->hasMany(DepartmentAchievement::class)->orderBy('sort_order');
    }

    public function activeAchievements()
    {
        return $this->hasMany(DepartmentAchievement::class)->where('is_active', true)->orderBy('sort_order');
    }
}
