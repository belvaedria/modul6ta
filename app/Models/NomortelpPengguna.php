<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NomortelpPengguna extends Model
{
    protected $table = 'nomortelp_pengguna';
    protected $primaryKey = 'notelppeng';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}