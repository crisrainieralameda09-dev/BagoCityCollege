<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'content', 'image_path', 'publishing_department', 'published_date', 'start_date', 'end_date', 'is_featured', 'is_active', 'created_by'])]
#[Hidden([])]
class Announcement extends Model
{
    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'published_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->image_path
            ? (str_starts_with($this->image_path, 'http') ? $this->image_path : '/storage/'.$this->image_path)
            : '');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('published_date', 'desc');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
