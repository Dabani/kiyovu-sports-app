<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HonoraryStatusType extends Model
{
    protected $fillable = ['code', 'name_en', 'name_fr', 'name_rw'];
}
