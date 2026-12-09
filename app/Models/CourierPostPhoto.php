<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Appends(['image_url'])]
class CourierPostPhoto extends Model
{
    protected $fillable = ['courier_post_id', 'image_path', 'sort_order'];

    public function post(): BelongsTo
    {
        return $this->belongsTo(CourierPost::class, 'courier_post_id');
    }

    public function getImageUrlAttribute(): string
    {
        return asset('storage/' . $this->image_path);
    }
}
