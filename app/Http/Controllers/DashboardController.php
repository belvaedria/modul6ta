<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama.
     */
    public function index()
    {
        // Tidak perlu mengirim data user, karena view bisa mengambilnya langsung dari Auth
        return view('dashboard');
    }
}