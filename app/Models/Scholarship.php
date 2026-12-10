<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'icon', 'description', 'details', 'sort_order', 'is_active'])]
class Scholarship extends Model
{
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function grantees()
    {
        return $this->hasMany(ScholarshipGrantee::class)->orderBy('name');
    }
}
