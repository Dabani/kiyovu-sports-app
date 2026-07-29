<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditFinding extends Model
{
    protected $fillable = [
        'audit_cycle_id', 'reference', 'finding', 'severity_id', 'recommendation',
        'responsible_user_id', 'due_date', 'status_id', 'resolution_notes',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(AuditCycle::class, 'audit_cycle_id');
    }

    public function severity(): BelongsTo
    {
        return $this->belongsTo(AuditFindingSeverity::class, 'severity_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(AuditFindingStatus::class, 'status_id');
    }

    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }
}
