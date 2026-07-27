<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPosition extends Model
{
    protected $fillable = [
        'user_id', 'organizational_position_id', 'start_date', 'end_date',
        'status_id', 'renewal_count', 'assigned_by_user_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(OrganizationalPosition::class, 'organizational_position_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(PositionAssignmentStatus::class, 'status_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by_user_id');
    }

    public function isCurrentlyActive(): bool
    {
        return $this->status?->code === 'active'
            && $this->start_date?->lessThanOrEqualTo(now())
            && ($this->end_date === null || $this->end_date->greaterThanOrEqualTo(now()));
    }
}
