<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GovernanceMeetingAttendee extends Model
{
    protected $fillable = [
        'governance_meeting_id', 'user_id', 'attendance_status_id', 'represented_by_user_id',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(GovernanceMeeting::class, 'governance_meeting_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(AttendanceStatus::class, 'attendance_status_id');
    }

    public function representedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'represented_by_user_id');
    }
}
