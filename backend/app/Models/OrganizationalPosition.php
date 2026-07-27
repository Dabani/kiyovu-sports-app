<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OrganizationalPosition extends Model
{
    protected $fillable = [
        'organizational_unit_id', 'title_en', 'title_fr', 'title_rw',
        'constitution_reference', 'default_term_years', 'is_renewable',
        'max_renewals', 'is_active',
    ];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'organizational_unit_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'organizational_position_permissions');
    }
}
