@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<section class="hero-section">
    <div class="hero-text">
        @auth
            {{-- Teks ini HANYA MUNCUL jika pengguna SUDAH LOGIN --}}
            <h2>Halo, {{ Auth::user()->namapeng }}!</h2>
            <p>Siap untuk memulai perjalanan Anda berikutnya?</p>
        @else
            {{-- Teks ini HANYA MUNCUL jika pengguna BELUM LOGIN (Tamu) --}}
            <h2>Selamat Datang di Ngangkot!</h2>
            <p>Solusi transportasi modern untuk kota Anda.</p>
        @endauth

        <div class="quick-search-container">
            <i class="fas fa-map-marker-alt"></i>
            <input type="text" placeholder="Masukkan tujuan Anda...">
            <button class="search-button">Cari Angkot</button>
        </div>
    </div>
</section>

<section class="quick-access-cards">
    <div class="card">
        <div class="card-icon" style="background-color: #e6f7ff; color: #1890ff;"><i class="fas fa-rocket"></i></div>
        <h3>Mulai Perjalanan</h3>
        <p>Rencanakan dan mulai perjalanan Anda sekarang.</p>
        <a href="{{ route('navigasi.index') }}" class="card-link">Mulai Sekarang <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="card">
        <div class="card-icon" style="background-color: #f9f0ff; color: #722ed1;"><i class="fas fa-map-signs"></i></div>
        <h3>Lihat Trayek</h3>
        <p>Jelajahi semua trayek angkot yang tersedia.</p>
        <a href="{{ route('trayek.index') }}" class="card-link">Lihat Semua Trayek <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="card">
        <div class="card-icon" style="background-color: #fffbe6; color: #faad14;"><i class="fas fa-book-open"></i></div>
        <h3>Edukasi</h3>
        <p>Pelajari tips dan informasi seputar transportasi.</p>
        <a href="{{ route('edukasi.index') }}" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
    </div>
     <div class="card">
        <div class="card-icon" style="background-color: #e6fffb; color: #13c2c2;"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>Lapor Dinas</h3>
        <p>Sampaikan keluhan atau masukan Anda.</p>
        <a href="{{ route('lapor.create') }}" class="card-link">Buat Laporan <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<section class="current-trip-info">
    <h3>Perjalanan Anda Saat Ini</h3>
    <div class="trip-card empty">
        <i class="fas fa-info-circle"></i>
        <p>Anda tidak memiliki perjalanan aktif saat ini.</p>
        <a href="#" class="btn-primary">Mulai Perjalanan Baru</a>
    </div>
</section>
@endsection