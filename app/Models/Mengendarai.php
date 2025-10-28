<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mengendarai extends Model
{
    protected $table = 'mengendarai';
    protected $primaryKey = 'idkendara';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}