<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Angkot extends Model
{
    protected $table = 'angkot';
    protected $primaryKey = 'idangkot';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}