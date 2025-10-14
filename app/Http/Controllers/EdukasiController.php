<?php
    namespace App\Http\Controllers;

    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    class EdukasiController extends Controller
    {
        /**
         * Menampilkan halaman Pusat Edukasi (Tips & FAQ).
         */
        public function index()
        {
            // Mengambil semua data dari tabel 'tips', diurutkan berdasarkan kolom 'id'
            $tips = DB::table('tips')->orderBy('id', 'asc')->get();

            // Mengambil semua data dari tabel 'faq', diurutkan berdasarkan kolom 'id'
            $faq = DB::table('faq')->orderBy('id', 'asc')->get();

            // Mengirim kedua data tersebut ke view 'edukasi.index'
            return view('edukasi.index', [
                'tips' => $tips,
                'faq' => $faq
            ]);
        }
    }
    
