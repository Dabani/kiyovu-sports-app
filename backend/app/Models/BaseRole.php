<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BaseRole extends Model
{
    protected $fillable = ['code', 'name_en', 'name_fr', 'name_rw', 'description', 'is_active', 'sort_order'];

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'base_role_permissions');
    }
}
