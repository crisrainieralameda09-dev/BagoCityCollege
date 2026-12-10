<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModuleAccess extends Model
{
    protected $fillable = ['user_id', 'tp_user_id', 'module_key'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function keysForUser(User $user): array
    {
        $keys = static::where('user_id', $user->id)
            ->when($user->tp_user_id, fn ($q) => $q->orWhere('tp_user_id', $user->tp_user_id))
            ->pluck('module_key')
            ->all();

        return array_values(array_unique($keys));
    }

    public static function userCan(User $user, string $moduleKey): bool
    {
        $granted = static::where('module_key', $moduleKey)
            ->where(fn ($q) => $q->where('user_id', $user->id)
                ->when($user->tp_user_id, fn ($q2) => $q2->orWhere('tp_user_id', $user->tp_user_id)))
            ->exists();

        // If the user has any grants configured, the module must be among them.
        // Users with zero grants are unrestricted (not yet configured by admin).
        if (! $granted) {
            $hasAny = static::where('user_id', $user->id)
                ->when($user->tp_user_id, fn ($q) => $q->orWhere('tp_user_id', $user->tp_user_id))
                ->exists();

            return ! $hasAny;
        }

        return true;
    }
}
