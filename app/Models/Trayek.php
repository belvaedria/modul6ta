<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trayek extends Model
{
    protected $table = 'trayek';
    protected $primaryKey = 'idtrayek';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}