<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HonoraryMembership extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'form_code', 'user_id', 'citation', 'conferred_at', 'conferred_by_user_id',
        'honorary_status_type_id', 'revoked_at', 'revocation_reason',
    ];

    protected function casts(): array
    {
        return ['conferred_at' => 'date', 'revoked_at' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conferredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conferred_by_user_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(HonoraryStatusType::class, 'honorary_status_type_id');
    }
}
