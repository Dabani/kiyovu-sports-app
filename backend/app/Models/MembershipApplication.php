<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipApplication extends Model
{
    protected $fillable = [
        'form_code', 'user_id', 'membership_category_id', 'motivation_statement',
        'sponsor_user_id', 'membership_status_type_id', 'submitted_at', 'decided_at',
        'decided_by_user_id', 'decision_notes',
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'date', 'decided_at' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MembershipCategory::class, 'membership_category_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(MembershipStatusType::class, 'membership_status_type_id');
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsor_user_id');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by_user_id');
    }
}
