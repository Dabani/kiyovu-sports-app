<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalCase extends Model
{
    use SoftDeletes;

    protected $table = 'legal_cases';

    protected $fillable = [
        'form_code', 'case_reference', 'case_type_id', 'title', 'description',
        'assigned_to_user_id', 'external_counsel', 'opened_at', 'closed_at', 'outcome', 'status_id',
    ];

    protected function casts(): array
    {
        return ['opened_at' => 'date', 'closed_at' => 'date'];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(LegalCaseType::class, 'case_type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(LegalCaseStatus::class, 'status_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }
}
