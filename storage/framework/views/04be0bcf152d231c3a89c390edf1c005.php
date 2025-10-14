

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-section">
    <div class="hero-text">
        <?php if(auth()->guard()->check()): ?>
            
            <h2>Halo, <?php echo e(Auth::user()->namapeng); ?>!</h2>
            <p>Siap untuk memulai perjalanan Anda berikutnya?</p>
        <?php else: ?>
            
            <h2>Selamat Datang di Ngangkot!</h2>
            <p>Solusi transportasi modern untuk kota Anda.</p>
        <?php endif; ?>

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
        <a href="<?php echo e(route('navigasi.index')); ?>" class="card-link">Mulai Sekarang <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="card">
        <div class="card-icon" style="background-color: #f9f0ff; color: #722ed1;"><i class="fas fa-map-signs"></i></div>
        <h3>Lihat Trayek</h3>
        <p>Jelajahi semua trayek angkot yang tersedia.</p>
        <a href="<?php echo e(route('trayek.index')); ?>" class="card-link">Lihat Semua Trayek <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="card">
        <div class="card-icon" style="background-color: #fffbe6; color: #faad14;"><i class="fas fa-book-open"></i></div>
        <h3>Edukasi</h3>
        <p>Pelajari tips dan informasi seputar transportasi.</p>
        <a href="<?php echo e(route('edukasi.index')); ?>" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
    </div>
     <div class="card">
        <div class="card-icon" style="background-color: #e6fffb; color: #13c2c2;"><i class="fas fa-exclamation-triangle"></i></div>
        <h3>Lapor Dinas</h3>
        <p>Sampaikan keluhan atau masukan Anda.</p>
        <a href="<?php echo e(route('lapor.create')); ?>" class="card-link">Buat Laporan <i class="fas fa-arrow-right"></i></a>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/dashboard.blade.php ENDPATH**/ ?>