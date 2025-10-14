<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Untuk mendapatkan data user yang login

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user(); // Ambil semua data user yang sedang login
        return view('profil', ['user' => $user]);
    }
}