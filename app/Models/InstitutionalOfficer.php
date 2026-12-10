<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['department', 'name', 'position', 'type', 'bio', 'photo_path', 'sort_order', 'is_active'])]
class InstitutionalOfficer extends Model
{
    public const TYPES = [
        'official' => 'College Official',
        'department_head' => 'Department Head',
        'additional_official' => 'Additional College Official',
    ];
    public const DEPARTMENT_THEMES = [
        'College of Information System' => 'green-black',
        'College of Criminology' => 'red-black',
        'College of Education' => 'blue-white',
        'College of Arts' => 'yellow-white',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->photo_path
            ? (str_starts_with($this->photo_path, 'http') ? $this->photo_path : '/storage/'.$this->photo_path)
            : '');
    }

    public function initials(): string
    {
        return collect(explode(' ', preg_replace('/^(Dr\.|Mr\.|Mrs\.|Ms\.|Prof\.)\s+/i', '', $this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }

    public function theme(): string
    {
        return self::DEPARTMENT_THEMES[$this->department] ?? 'blue-white';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
