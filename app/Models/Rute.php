<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    protected $table = 'rute';
    protected $primaryKey = 'norute';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}