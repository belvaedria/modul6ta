<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $table = 'faq';
    // PK sudah 'id' dan auto-increment,
    // jadi tidak perlu di-setting
    public $timestamps = false;
}