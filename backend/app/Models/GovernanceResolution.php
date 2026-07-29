<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GovernanceResolution extends Model
{
    protected $fillable = [
        'governance_meeting_id', 'resolution_text', 'votes_for', 'votes_against',
        'votes_abstain', 'outcome_status_id',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(GovernanceMeeting::class, 'governance_meeting_id');
    }

    public function outcome(): BelongsTo
    {
        return $this->belongsTo(ResolutionOutcomeStatus::class, 'outcome_status_id');
    }
}
