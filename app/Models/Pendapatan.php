<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendapatan extends Model
{
    protected $table = 'pendapatan';
    protected $primaryKey = 'idpendapatan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}