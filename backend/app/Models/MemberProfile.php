<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MemberProfile extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'membership_number', 'membership_category_id', 'membership_status_type_id',
        'membership_application_id', 'joined_at', 'resigned_at', 'resignation_reason',
        'fee_exempt', 'fee_exemption_reason',
    ];

    protected function casts(): array
    {
        return ['joined_at' => 'date', 'resigned_at' => 'date', 'fee_exempt' => 'boolean'];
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

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }
}
