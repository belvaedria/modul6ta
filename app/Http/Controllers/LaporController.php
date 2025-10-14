<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Untuk upload file yang aman

class LaporController extends Controller
{
    /**
     * Menampilkan form untuk membuat laporan baru.
     */
    public function create()
    {
        // Ambil data plat angkot untuk dropdown
        $angkots = DB::table('angkot')->select('plat_angkot')->get();
        return view('lapor.create', ['angkots' => $angkots]);
    }

    /**
     * Menyimpan laporan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tujuan' => 'required|string',
            'keluhan' => 'required|string',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Maks 2MB
        ]);

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            // Simpan file ke storage/app/public/lampiran
            $lampiranPath = $request->file('lampiran')->store('lampiran', 'public');
        }

        // Generate ID Keluhan baru
        $lastKeluhan = DB::table('keluhan')->orderBy('idkeluhan', 'desc')->first();
        $newId = 'KL001';
        if ($lastKeluhan) {
            $lastIdNumber = (int)substr($lastKeluhan->idkeluhan, 2);
            $newId = 'KL' . str_pad($lastIdNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        DB::table('keluhan')->insert([
            'idkeluhan' => $newId,
            'tgl_keluhan' => now(), // Waktu saat ini
            'tujuan_keluhan' => $request->tujuan,
            'isi_keluhan' => $request->keluhan,
            'lampiran' => $lampiranPath,
            'idpeng' => Auth::id(), // ID pengguna yang sedang login
            'status' => 'Belum Direspons', // Status default
        ]);

        return redirect()->route('lapor.create')->with('success', 'Laporan berhasil dikirim!');
    }

    /**
     * Menampilkan riwayat laporan pengguna.
     */
    public function history()
    {
        $userId = Auth::id();
        $semuaLaporan = DB::table('keluhan')->where('idpeng', $userId)->orderBy('tgl_keluhan', 'desc')->get();
        
        // Memfilter laporan berdasarkan status
        $laporanSudahDirespons = $semuaLaporan->where('status', 'Sudah Direspons');
        $laporanBelumDirespons = $semuaLaporan->where('status', 'Belum Direspons');

        return view('lapor.history', [
            'semuaLaporan' => $semuaLaporan,
            'laporanSudahDirespons' => $laporanSudahDirespons,
            'laporanBelumDirespons' => $laporanBelumDirespons,
        ]);
    }
}