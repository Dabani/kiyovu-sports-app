<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GovernanceMeeting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organizational_unit_id', 'meeting_type_id', 'title', 'scheduled_at', 'location',
        'agenda', 'quorum_required_percent', 'quorum_met', 'minutes', 'status_id', 'convened_by_user_id',
    ];

    protected function casts(): array
    {
        return ['scheduled_at' => 'datetime', 'quorum_met' => 'boolean'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'organizational_unit_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(MeetingType::class, 'meeting_type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MeetingStatus::class, 'status_id');
    }

    public function convenedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'convened_by_user_id');
    }

    public function attendees(): HasMany
    {
        return $this->hasMany(GovernanceMeetingAttendee::class);
    }

    public function resolutions(): HasMany
    {
        return $this->hasMany(GovernanceResolution::class);
    }
}
