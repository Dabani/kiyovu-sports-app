<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ElectionCycle extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'form_code', 'organizational_position_id', 'title', 'nomination_opens_at',
        'nomination_closes_at', 'voting_at', 'status_id', 'managed_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'nomination_opens_at' => 'date', 'nomination_closes_at' => 'date', 'voting_at' => 'date',
        ];
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(OrganizationalPosition::class, 'organizational_position_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(ElectionCycleStatus::class, 'status_id');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(ElectionCandidate::class);
    }
}
