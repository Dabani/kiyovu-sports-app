<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElectionResult extends Model
{
    protected $fillable = [
        'election_candidate_id', 'votes_received', 'is_winner', 'certified_by_user_id', 'certified_at',
    ];

    protected function casts(): array
    {
        return ['is_winner' => 'boolean', 'certified_at' => 'date'];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(ElectionCandidate::class, 'election_candidate_id');
    }

    public function certifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'certified_by_user_id');
    }
}
