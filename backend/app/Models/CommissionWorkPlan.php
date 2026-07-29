<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionWorkPlan extends Model
{
    protected $fillable = [
        'form_code', 'organizational_unit_id', 'year', 'objectives', 'key_activities',
        'budget_estimate', 'submitted_by_user_id', 'approved_by_user_id', 'approved_at',
        'status_id', 'progress_notes',
    ];

    protected function casts(): array
    {
        return ['approved_at' => 'date', 'budget_estimate' => 'decimal:2'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class, 'organizational_unit_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(WorkPlanStatus::class, 'status_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
