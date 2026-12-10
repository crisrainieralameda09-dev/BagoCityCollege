<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Model;

#[Appends(['file_url', 'download_name'])]
class ResearchJournal extends Model
{
    protected $fillable = ['title', 'description', 'file_path', 'file_name', 'volume', 'issue', 'published_date', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'published_date' => 'date'];

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getDownloadNameAttribute(): string
    {
        return $this->file_name ?: basename($this->file_path);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('published_date');
    }
}
