

<?php $__env->startSection('title', 'Riwayat Laporan'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  .tab-button.active { background-color: #3b82f6; color: white; }
  .tab-button:not(.active):hover { background-color: #dbeafe; }
  .laporan-content.hidden { display: none; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
    <h2 class="text-3xl font-bold text-blue-700 text-center mb-6">Riwayat Lapor Dinas</h2>

    <div class="flex bg-blue-100 rounded-full p-1 mb-6">
        <button id="tabSemua" class="tab-button active flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentSemua', this)">
            Semua (<?php echo e(count($semuaLaporan)); ?>)
        </button>
        <button id="tabSudahDirespons" class="tab-button flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentSudahDirespons', this)">
            Direspons (<?php echo e(count($laporanSudahDirespons)); ?>)
        </button>
        <button id="tabBelumDirespons" class="tab-button flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentBelumDirespons', this)">
            Belum Direspons (<?php echo e(count($laporanBelumDirespons)); ?>)
        </button>
    </div>

    <div id="contentSemua" class="laporan-content space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $semuaLaporan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('lapor.partials.laporan-card', ['laporan' => $laporan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center text-gray-500 py-4">Anda belum pernah membuat laporan.</p>
        <?php endif; ?>
    </div>

    <div id="contentSudahDirespons" class="laporan-content space-y-4 hidden">
         <?php $__empty_1 = true; $__currentLoopData = $laporanSudahDirespons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('lapor.partials.laporan-card', ['laporan' => $laporan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center text-gray-500 py-4">Tidak ada laporan yang sudah direspons.</p>
        <?php endif; ?>
    </div>

    <div id="contentBelumDirespons" class="laporan-content space-y-4 hidden">
        <?php $__empty_1 = true; $__currentLoopData = $laporanBelumDirespons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $laporan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php echo $__env->make('lapor.laporan-card', ['laporan' => $laporan], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-center text-gray-500 py-4">Semua laporan Anda sudah direspons.</p>
        <?php endif; ?>
    </div>
  </div>
  <div class="text-center mt-6">
    <a href="<?php echo e(route('lapor.create')); ?>" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition">
        Buat Laporan Baru
    </a>
  </div>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
  function showTab(tabId, element) {
    document.querySelectorAll('.laporan-content').forEach(tab => tab.classList.add('hidden'));
    document.getElementById(tabId).classList.remove('hidden');

    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    element.classList.add('active');
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/lapor/history.blade.php ENDPATH**/ ?>