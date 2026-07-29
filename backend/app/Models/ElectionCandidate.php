<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ElectionCandidate extends Model
{
    protected $fillable = ['election_cycle_id', 'user_id', 'manifesto', 'status_id'];

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(ElectionCycle::class, 'election_cycle_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(CandidateStatus::class, 'status_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(ElectionResult::class);
    }
}
