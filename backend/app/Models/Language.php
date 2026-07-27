<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = ['code', 'name_native', 'name_en', 'is_active', 'sort_order'];
}
