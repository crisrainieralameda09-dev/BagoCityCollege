<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkAtBcc extends Model
{
    protected $table = 'work_at_bcc';

    protected $fillable = ['icon', 'name', 'description', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
