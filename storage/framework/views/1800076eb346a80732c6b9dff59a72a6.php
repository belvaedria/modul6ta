

<?php $__env->startSection('title', 'Formulir Lapor Dinas'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.popup-notification {
  position: fixed; top: 1.5rem; right: 1.5rem;
  transform: translateX(120%);
  transition: transform 0.5s ease-in-out;
  z-index: 100;
}
.popup-notification.show {
  transform: translateX(0);
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php if(session('success')): ?>
  <div id="popupNotification" class="popup-notification bg-green-600 text-white py-3 px-5 rounded-lg shadow-xl flex items-center space-x-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
    <span><?php echo e(session('success')); ?></span>
  </div>
<?php endif; ?>

<div class="fixed top-24 right-6 z-50 bg-white p-3 rounded-full shadow-lg border border-gray-200">
    <a href="<?php echo e(route('lapor.history')); ?>" title="Lihat Riwayat Laporan">
         <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-gray-700 hover:text-blue-600 transition">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
    </a>
</div>

<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <form action="<?php echo e(route('lapor.store')); ?>" method="post" enctype="multipart/form-data" 
    class="bg-white rounded-xl p-8 shadow-lg border border-blue-200 max-w-md mx-auto">
    <?php echo csrf_field(); ?>
    <h2 class="text-2xl font-bold text-blue-700 mb-8 text-center">Form Lapor Dinas</h2>

    <fieldset class="mb-6">
        <label for="tujuan" class="font-semibold text-blue-700 mb-3 block">Pilih Tujuan (Plat Angkot)</label>
        <select id="tujuan" name="tujuan" required class="w-full p-3 rounded-lg border border-blue-300 bg-gray-50 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
          <option value="">-- Pilih Angkot --</option>
          <?php $__currentLoopData = $angkots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $angkot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($angkot->plat_angkot); ?>" <?php echo e(old('tujuan') == $angkot->plat_angkot ? 'selected' : ''); ?>>
            <?php echo e($angkot->plat_angkot); ?>

          </option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['tujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </fieldset>

    <div class="mb-6">
      <label for="keluhan" class="font-semibold text-blue-700 block mb-2">Isi Keluhan</label>
      <textarea id="keluhan" name="keluhan" rows="6" placeholder="Tuliskan keluhan Anda secara detail..." required class="w-full p-3 rounded-lg border border-blue-300 resize-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"><?php echo e(old('keluhan')); ?></textarea>
      <?php $__errorArgs = ['keluhan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="mb-8">
      <label for="lampiran" class="font-semibold text-blue-700 block mb-2">Lampiran (Opsional)</label>
      <input id="lampiran" name="lampiran" type="file" class="hidden" />
      <label for="lampiran" 
        class="inline-block cursor-pointer rounded-md bg-gray-200 text-gray-800 px-4 py-2 hover:bg-gray-300 transition duration-200 select-none border border-gray-300">
        Pilih File
      </label>
      <span id="fileName" class="ml-3 text-sm text-gray-600 select-text">Belum ada file dipilih</span>
      <?php $__errorArgs = ['lampiran'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="text-center">
      <button type="submit" 
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition duration-200 w-full">
        Kirim Laporan
      </button>
    </div>
  </form>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>  
  const inputFile = document.getElementById('lampiran');
  const fileNameSpan = document.getElementById('fileName');
  if(inputFile) {
    inputFile.addEventListener('change', () => {
      const fileName = inputFile.files.length > 0 ? inputFile.files[0].name : 'Belum ada file dipilih';
      fileNameSpan.textContent = fileName;
    });
  }

  const popup = document.getElementById('popupNotification');
  if(popup) {
    setTimeout(() => { popup.classList.add('show'); }, 100);
    setTimeout(() => { 
      if(popup) popup.classList.remove('show'); 
    }, 5000);
  }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/lapor/create.blade.php ENDPATH**/ ?>