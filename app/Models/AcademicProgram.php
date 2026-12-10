<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AcademicProgram extends Model
{
    protected $fillable = ['name', 'slug', 'degree_level', 'description', 'benefits', 'career_opportunities', 'image_path', 'duration_years', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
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

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function galleries()
    {
        return $this->hasMany(AcademicProgramGallery::class)->orderBy('sort_order');
    }

    public function activeGalleries()
    {
        return $this->hasMany(AcademicProgramGallery::class)->where('is_active', true)->orderBy('sort_order');
    }
}
