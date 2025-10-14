

<?php $__env->startSection('title', 'Pusat Edukasi Ngangkot'); ?>

<?php $__env->startPush('styles'); ?>

<script src="https://cdn.tailwindcss.com"></script>

<style>
    /* CSS untuk tampilan tips */
    details[open] summary::after {
      content: "▲";
      float: right;
      font-weight: bold;
    }
    summary::after {
      content: "▼";
      float: right;
      font-weight: bold;
    }

    /* Gaya untuk tombol tab (Tips & FAQ) */
    .tab-button.active {
        background-color: #3b82f6; /* bg-blue-500 */
        color: white;
    }
    .tab-button:not(.active) {
        background-color: #dbeafe; /* bg-blue-100 */
        color: #2563eb; /* text-blue-600 */
    }
    .tab-button:not(.active):hover {
        background-color: #bfdbfe;
    }
    .content-section.hidden {
        display: none;
    }

    /* Gaya untuk kartu Tips */
    .tip-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .tip-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }
    
    /* Gaya untuk item FAQ (accordion) */
    .faq-item summary {
        list-style: none;
        cursor: pointer;
    }
    .faq-item summary::-webkit-details-marker {
        display: none;
    }
    .faq-item:hover {
        background-color: #eff6ff; /* bg-blue-50 */
    }
    details[open] summary ~ * {
        animation: sweep .5s ease-in-out;
    }
    @keyframes sweep {
        0%    {opacity: 0; transform: translateY(-10px)}
        100%  {opacity: 1; transform: translateY(0)}
    }

    .tip-item {
      transition: all 0.3s ease;
      cursor: pointer;
    }
    .tip-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }

    /* Styling untuk item FAQ */
    .faq-item {
      transition: background-color 0.3s ease;
      cursor: pointer;
    }
    .faq-item:hover {
      background-color: #dbeafe;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <!-- Header Description -->
  <div class="text-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Pusat Edukasi Ngangkot</h1>
    <p class="text-gray-600">Temukan tips berguna dan jawaban atas pertanyaan seputar angkot untuk perjalanan yang aman dan nyaman.</p>
  </div>

  <!-- Search Box -->
  <div class="mb-6 max-w-lg mx-auto w-full">
    <input id="searchInput" type="search" placeholder="Cari tips atau pertanyaan..." class="w-full px-5 py-3 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 shadow-sm" onkeyup="filterContent()" />
  </div>

  <!-- Tabs for Tips and FAQ -->
  <div class="flex justify-center mb-8 space-x-4">
    <button id="tabTips" onclick="showTab('tips', this)" class="px-5 py-2 rounded-full font-semibold shadow-md transition tab-button active">Tips</button>
    <button id="tabFaq" onclick="showTab('faq', this)" class="px-5 py-2 rounded-full font-semibold shadow-md transition tab-button">FAQ</button>
  </div>

  <!-- Tips Section -->
  <section id="contentTips" class="content-section">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6 text-center">Tips Aman & Nyaman Naik Angkot</h2>
    <div class="grid md:grid-cols-2 gap-6">
      <?php $__empty_1 = true; $__currentLoopData = $tips; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="rounded-xl p-6 shadow-lg border border-gray-200 tip-item bg-white">
          <h3 class="font-bold text-gray-800 mb-2 text-lg"><?php echo e($tip->judul); ?></h3>
          <p class="text-gray-600 text-sm leading-relaxed"><?php echo e($tip->deskripsi); ?></p>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="md:col-span-2 text-center text-gray-500">Tidak ada tips yang tersedia saat ini.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="contentFaq" class="content-section hidden">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6 text-center">Pertanyaan yang Sering Diajukan (FAQ)</h2>
    <div class="space-y-4">
      <?php $__empty_1 = true; $__currentLoopData = $faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="rounded-xl shadow-md border border-gray-200 bg-white faq-item">
            <details class="p-6">
              <summary class="font-bold text-gray-800 text-base"><?php echo e($f->pertanyaan); ?></summary>
              <p class="mt-4 text-gray-600 text-sm leading-relaxed border-t border-gray-200 pt-4"><?php echo e($f->jawaban); ?></p>
            </details>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-center text-gray-500">Tidak ada FAQ yang tersedia saat ini.</p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function showTab(tab, btnElement) {
      document.querySelectorAll('.content-section').forEach(sec => sec.classList.add('hidden'));
      document.getElementById('content' + tab.charAt(0).toUpperCase() + tab.slice(1)).classList.remove('hidden');
      
      document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
      btnElement.classList.add('active');

      document.getElementById('searchInput').value = '';
      filterContent();
    }

    function filterContent() {
      const input = document.getElementById('searchInput').value.toLowerCase().trim();
      const keywords = input.split(/\s+/).filter(Boolean);

      const tipsVisible = !document.getElementById('contentTips').classList.contains('hidden');

      if (tipsVisible) {
        document.querySelectorAll('.tip-item').forEach(item => {
          const content = item.textContent.toLowerCase();
          const matches = keywords.every(kw => content.includes(kw));
          item.style.display = matches ? 'block' : 'none';
        });
      } else {
        document.querySelectorAll('.faq-item').forEach(item => {
          const content = item.textContent.toLowerCase();
          const matches = keywords.every(kw => content.includes(kw));
          item.style.display = matches ? 'block' : 'none';
        });
      }
    }
    // Set default tab on page load
    document.addEventListener('DOMContentLoaded', () => {
        showTab('tips', document.getElementById('tabTips'));
    });
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/edukasi/index.blade.php ENDPATH**/ ?>