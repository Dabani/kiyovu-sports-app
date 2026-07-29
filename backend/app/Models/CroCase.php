<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CroCase extends Model
{
    use SoftDeletes;

    protected $table = 'cro_cases';

    protected $fillable = [
        'case_number', 'dispute_type_id', 'complainant_user_id', 'respondent_user_id',
        'summary', 'filed_at', 'hearing_scheduled_at', 'decision', 'decided_at', 'status_id',
    ];

    protected function casts(): array
    {
        return ['filed_at' => 'date', 'hearing_scheduled_at' => 'datetime', 'decided_at' => 'date'];
    }

    public function disputeType(): BelongsTo
    {
        return $this->belongsTo(CroDisputeType::class, 'dispute_type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(CroCaseStatus::class, 'status_id');
    }

    public function complainant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'complainant_user_id');
    }

    public function respondent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'respondent_user_id');
    }
}
