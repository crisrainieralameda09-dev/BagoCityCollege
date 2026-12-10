<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'department', 'theme', 'content', 'image_path', 'is_active', 'updated_by'])]
class MissionContent extends Model
{
    public const THEMES = [
        'green-black' => ['label' => 'Green & Black', 'primary' => '#15803d', 'dark' => '#14532d', 'soft' => '#f0fdf4'],
        'red-black' => ['label' => 'Red & Black', 'primary' => '#b91c1c', 'dark' => '#450a0a', 'soft' => '#fef2f2'],
        'blue-white' => ['label' => 'Blue & White', 'primary' => '#0056B3', 'dark' => '#003B73', 'soft' => '#eff6ff'],
        'yellow-white' => ['label' => 'Yellow & White', 'primary' => '#d97706', 'dark' => '#78350f', 'soft' => '#fffbeb'],
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function themeColors(): array
    {
        return self::THEMES[$this->theme] ?? self::THEMES['blue-white'];
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->image_path
            ? (str_starts_with($this->image_path, 'http') ? $this->image_path : '/storage/'.$this->image_path)
            : '');
    }

    public function paragraphs(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', $this->content))));
    }
}
