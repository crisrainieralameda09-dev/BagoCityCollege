<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TpUser extends Model
{
    protected $fillable = ['api_id', 'name', 'email', 'role', 'payload'];

    protected $casts = ['payload' => 'array'];

    public function accesses(): HasMany
    {
        return $this->hasMany(ModuleAccess::class, 'tp_user_id', 'api_id');
    }
}
