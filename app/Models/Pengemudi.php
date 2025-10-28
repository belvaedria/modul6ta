<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengemudi extends Model
{
    protected $table = 'pengemudi';
    protected $primaryKey = 'idpmd';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}