<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // ... (method showRegistrationForm yang sebelumnya sudah benar) ...
    public function showRegistrationForm() { 
        return view('auth.register'); 
    }

    public function register(Request $request)
    {
        $request->validate([
            'namapeng' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pengguna,email', // Cek ke kolom 'email'
            'password' => 'required|string|min:6',
            'pekerjaan' => 'required|string',
            'agree' => 'required',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'agree.required' => 'Anda harus menyetujui Syarat dan Ketentuan.'
        ]);

        $lastUser = DB::table('pengguna')->orderBy('idpeng', 'desc')->first();
        $newId = 'PG001';
        if ($lastUser) {
            $lastIdNumber = (int)substr($lastUser->idpeng, 2);
            $newId = 'PG' . str_pad($lastIdNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        User::create([
            'idpeng' => $newId,
            'namapeng' => $request->namapeng,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password DI-HASH!
            'pekerjaan_peng' => $request->pekerjaan,
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // ... (method showLoginForm yang sebelumnya sudah benar) ...
    public function showLoginForm() { 
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Proses login sekarang SANGAT sederhana karena nama kolom sudah standar
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/'); // Redirect ke dashboard
        }

        return back()->withErrors([
            'email' => 'Email atau Password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // ... (method logout yang sebelumnya sudah benar) ...
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

}