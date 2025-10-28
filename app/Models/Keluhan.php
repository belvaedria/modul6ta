<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluhan extends Model
{
    protected $table = 'keluhan';
    protected $primaryKey = 'idkeluhan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}