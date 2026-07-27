<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationalUnit extends Model
{
    protected $fillable = [
        'organizational_unit_type_id', 'name_en', 'name_fr', 'name_rw',
        'constitution_reference', 'is_active',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnitType::class, 'organizational_unit_type_id');
    }

    public function positions(): HasMany
    {
        return $this->hasMany(OrganizationalPosition::class);
    }
}
