<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NavigasiController extends Controller
{
    /**
     * Menampilkan halaman utama navigasi.
     */
    public function index()
    {
        return view('navigasi.index');
    }

    /**
     * API: Mengambil semua nama jalan unik untuk autocomplete.
     */
    public function getAllLokasi()
    {
        $lokasi = DB::table('jalan_dilalui')
                    ->distinct()
                    ->orderBy('nama_jalan', 'asc')
                    ->pluck('nama_jalan');
        
        return response()->json($lokasi);
    }

    /**
     * API: Mencari rute angkot berdasarkan lokasi awal dan tujuan.
     */
    public function search(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'awal' => 'required|string',
            'tujuan' => 'required|string',
        ]);

        $awal = $validated['awal'];
        $tujuan = $validated['tujuan'];
        
        // Query yang lebih aman menggunakan parameter binding
        $results = DB::select("
            SELECT t.idtrayek as kode_angkot, 
                   GROUP_CONCAT(jd.nama_jalan ORDER BY jd.urutan_berangkat SEPARATOR ' → ') as rute, 
                   r.tarif_rute as tarif, 
                   ROUND(r.panjang_rute / 0.5) as estimasi
            FROM trayek t
            JOIN rute r ON t.norute = r.norute
            JOIN jalan_dilalui jd ON t.norute = jd.norute
            WHERE t.norute IN (
                SELECT norute FROM jalan_dilalui WHERE nama_jalan = ?
            ) AND t.norute IN (
                SELECT norute FROM jalan_dilalui WHERE nama_jalan = ?
            )
            GROUP BY t.idtrayek, r.tarif_rute, r.panjang_rute
            HAVING LOCATE(?, rute) > 0 AND LOCATE(?, rute) > 0
        ", [$awal, $tujuan, $awal, $tujuan]);

        return response()->json($results);
    }
}