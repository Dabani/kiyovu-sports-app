<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipCategory extends Model
{
    protected $fillable = ['code', 'name_en', 'name_fr', 'name_rw', 'constitution_reference', 'is_active'];
}
