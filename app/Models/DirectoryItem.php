<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectoryItem extends Model
{
    protected $fillable = ['department', 'head_name', 'head_position', 'phone', 'email', 'location', 'icon', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('department');
    }
}
