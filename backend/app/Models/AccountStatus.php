<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountStatus extends Model
{
    protected $fillable = ['code', 'name_en', 'name_fr', 'name_rw', 'allows_login', 'is_active'];
}
