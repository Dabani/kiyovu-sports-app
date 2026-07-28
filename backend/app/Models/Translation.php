<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Translation extends Model
{
    protected $fillable = ['group', 'key', 'language_id', 'value'];

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
