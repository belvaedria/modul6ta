<?php

namespace App\Models;

// Ganti 'Model' di bawah ini...
// use Illuminate\Database\Eloquent\Model;
// ...menjadi 'Authenticatable'
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'idpeng';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    /**
     * Kolom yang harus disembunyikan saat diubah jadi JSON/array.
     * (Penting untuk keamanan password)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}