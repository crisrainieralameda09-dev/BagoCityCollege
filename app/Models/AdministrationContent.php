<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['title', 'subtitle', 'content', 'location', 'hours', 'phone', 'email', 'head_name', 'head_position', 'head_message', 'image_path', 'is_active', 'updated_by'])]
class AdministrationContent extends Model
{
    protected $casts = [
        'is_active' => 'boolean',
    ];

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
        return array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', (string) $this->content))));
    }
}
