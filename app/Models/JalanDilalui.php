<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JalanDilalui extends Model
{
    protected $table = 'jalan_dilalui';
    protected $primaryKey = 'idjalan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
}