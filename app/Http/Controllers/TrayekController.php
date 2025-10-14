<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TrayekController extends Controller
{
    /**
     * Menampilkan halaman daftar semua trayek.
     */
    public function index()
    {
        $trayeks = DB::table('trayek as t')
            ->join('rute as r', 't.norute', '=', 'r.norute')
            ->select('t.idtrayek', 't.titik_awal', 't.titik_akhir')
            ->orderBy('t.idtrayek')
            ->get();

        return view('trayek.index', ['trayeks' => $trayeks]);
    }

    /**
     * Memberikan data detail satu trayek dalam format JSON (untuk AJAX).
     */
    public function show($idtrayek)
    {
        $detail = DB::table('trayek as t')
            ->join('rute as r', 't.norute', '=', 'r.norute')
            ->where('t.idtrayek', $idtrayek)
            ->first();

        if (!$detail) {
            return response()->json(['error' => 'Trayek tidak ditemukan'], 404);
        }

        $detail->jalan_berangkat_array = DB::table('jalan_dilalui')
            ->where('norute', $detail->norute)
            ->whereNotNull('urutan_berangkat')
            ->orderBy('urutan_berangkat', 'asc')
            ->pluck('nama_jalan');

        $detail->jalan_pulang_array = DB::table('jalan_dilalui')
            ->where('norute', $detail->norute)
            ->whereNotNull('urutan_pulang')
            ->orderBy('urutan_pulang', 'asc')
            ->pluck('nama_jalan');
        
        return response()->json($detail);
    }
}