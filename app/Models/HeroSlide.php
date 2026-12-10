<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'image_path', 'button_text', 'button_link', 'sort_order', 'is_active', 'start_date', 'end_date'])]
#[Hidden([])]
class HeroSlide extends Model
{
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->image_path
            ? (str_starts_with($this->image_path, 'http') ? $this->image_path : '/storage/'.$this->image_path)
            : '');
    }

    public function scopeActive($query)
    {
        $cutoff = static::scheduleCutoff();

        return $query->where('is_active', true)
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', $cutoff);
            })
            ->where(function ($q) use ($cutoff) {
                $q->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $cutoff);
            })
            ->orderBy('sort_order');
    }

    public static function scheduleCutoff(): string
    {
        $now = now('Asia/Manila');
        $cutoff = $now->toDateString();

        if ($now->format('H:i:s') < '08:00:00') {
            $cutoff = $now->copy()->subDay()->toDateString();
        }

        return $cutoff;
    }

    public function isExpired(): bool
    {
        if (!$this->end_date) {
            return false;
        }
        return $this->end_date->toDateString() < static::scheduleCutoff();
    }

    public function isScheduled(): bool
    {
        if (!$this->start_date) {
            return false;
        }
        return $this->start_date->toDateString() > static::scheduleCutoff();
    }
}
