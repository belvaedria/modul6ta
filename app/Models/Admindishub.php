<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admindishub extends Model
{
    protected $table = 'admindishub';
    protected $primaryKey = 'idadmin';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}