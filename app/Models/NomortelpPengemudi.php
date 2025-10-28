<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomortelpPengemudi extends Model
{
    protected $table = 'nomortelp_pengemudi';
    protected $primaryKey = 'notelppmd';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}