<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    protected $fillable = [
        'code', 'name_en', 'name_fr', 'name_rw', 'icon', 'route_path', 'sort_order', 'is_active',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class);
    }
}
