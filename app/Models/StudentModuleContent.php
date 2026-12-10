<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['key', 'payload', 'is_active', 'updated_by'])]
class StudentModuleContent extends Model
{
    protected $casts = [
        'payload' => 'array',
        'is_active' => 'boolean',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Merged payload: stored values override config defaults.
     */
    public function data(): array
    {
        $defaults = config("student-modules.{$this->key}.payload", []);
        return array_merge($defaults, $this->payload ?? []);
    }

    public static function for(string $key): ?self
    {
        return static::where('key', $key)->where('is_active', true)->first();
    }

    public static function payloadFor(string $key): array
    {
        $record = static::for($key);
        $defaults = config("student-modules.{$key}.payload", []);

        return $record ? $record->data() : $defaults;
    }
}
