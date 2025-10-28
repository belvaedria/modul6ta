<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tips extends Model
{
    protected $table = 'tips';
    // PK sudah 'id' dan auto-increment, jadi tidak perlu di-setting
    public $timestamps = false;
}