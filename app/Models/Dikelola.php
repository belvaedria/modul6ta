<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dikelola extends Model
{
    protected $table = 'dikelola';
    protected $primaryKey = 'idkelola';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}