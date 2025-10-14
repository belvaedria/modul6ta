<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navigasi Angkot Bandung</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body, #app {
      height: 100vh;
      min-height: 100vh;
      width: 100vw;
      display: flex;
      flex-direction: row;
      background: #f5f5f5;
    }
    .sidebar {
      background: #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07);
      width: 400px;
      min-width: 320px;
      max-width: 480px;
      height: 100vh;
      display: flex;
      flex-direction: column;
      padding: 32px 32px 32px 32px;
      border-radius: 0 32px 32px 0;
    }
    #map {
      flex: 1;
      height: 100vh;
      min-width: 0;
      z-index: 1;
    }
    .input-wrap {
      position: relative;
      margin-bottom: 24px;
    }
    .input-icon {
      position: absolute;
      left: 18px;
      top: 50%;
      transform: translateY(-50%);
      color: #2563eb;
      font-size: 1.2rem;
      pointer-events: none;
      z-index: 2;
    }
    .input-box {
      padding-left: 48px !important;
      border-radius: 9999px !important;
      background: #bae6fd !important;
      border: 2px solid #2563eb;
      font-weight: 500;
      color: #2563eb;
      height: 48px;
      width: 100%;
      margin-bottom: 0;
    }
    .input-box:focus { outline: 2px solid #2563eb; }
    .suggestion-box {
      position: absolute;
      left: 0; right: 0; top: 110%;
      background: #fff; border-radius: 16px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.07);
      z-index: 50;
      max-height: 200px;
      overflow-y: auto;
      border: 1px solid #e0e7ef;
      margin-top: 2px;
    }
    .suggestion-item {
      padding: 12px 24px;
      cursor: pointer;
      color: #2563eb;
      font-size: 1rem;
      border-radius: 12px;
    }
    .suggestion-item:hover {
      background: #e0f2fe;
    }
  </style>
</head>
<body>
  <div id="app">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="flex items-center gap-3 mb-8">
            
            <a href="<?php echo e(route('dashboard')); ?>" class="back-btn" title="Kembali ke Beranda">
                <svg class="w-6 h-6" fill="#" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <h2 class="text-xl font-bold text-gray-800 mb-0">Mau ke mana hari ini?</h2>
        </div>

      <form id="formCari" class="space-y-1 relative">
        <div class="input-wrap">
          <span class="input-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="#fff" viewBox="0 0 24 24" stroke="#2563eb">
              <circle cx="12" cy="12" r="10" stroke="#2563eb" stroke-width="2" fill="#bae6fd"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l2 2"/>
            </svg>
          </span>
          <input type="text" id="lokasi_awal" autocomplete="off" placeholder="Lokasi awal..." class="input-box" />
          <div id="suggestion-awal" class="suggestion-box hidden"></div>
        </div>
        <div class="input-wrap">
          <span class="input-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="#fff" viewBox="0 0 24 24" stroke="#2563eb">
              <circle cx="12" cy="12" r="10" stroke="#2563eb" stroke-width="2" fill="#bae6fd"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h8"/>
            </svg>
          </span>
          <input type="text" id="lokasi_tujuan" autocomplete="off" placeholder="Lokasi tujuan..." class="input-box" />
          <div id="suggestion-tujuan" class="suggestion-box hidden"></div>
        </div>
        <button type="submit" class="w-full h-12 my-12 bg-blue-500 text-white rounded-full font-bold text-lg shadow hover:bg-blue-600 transition mt-2">Cari Angkot</button>
      </form>
      <div id="hasil" class="mt-8"></div>
    </div>
    <!-- Map -->
    <div id="map"></div>
  </div>

  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <script>
    // Ambil data lokasi dari database
    let lokasiList = [];

    // URL AJAX DIMODIFIKASI untuk mengambil daftar lokasi
    fetch('<?php echo e(route("api.lokasi.all")); ?>') // <-- Pastikan ini sudah benar
      .then(r => r.json())
      .then(data => { lokasiList = data; });

    // Autocomplete function dengan delay hide
    function setupAutocomplete(inputId, suggestionId) {
      const input = document.getElementById(inputId);
      const box = document.getElementById(suggestionId);

      input.addEventListener('input', function() {
        const val = this.value.toLowerCase();
        box.innerHTML = '';
        if (!val) { box.classList.add('hidden'); return; }
        const filtered = lokasiList.filter(l => l.toLowerCase().includes(val)).slice(0, 10);
        if (filtered.length === 0) { box.classList.add('hidden'); return; }
        filtered.forEach(lokasi => {
          const div = document.createElement('div');
          div.textContent = lokasi;
          div.className = 'suggestion-item';
          // Gunakan mousedown agar tidak tertutup sebelum klik
          div.addEventListener('mousedown', function(e) {
            e.preventDefault();
            input.value = lokasi;
            box.classList.add('hidden');
          });
          box.appendChild(div);
        });
        box.classList.remove('hidden');
      });
      // Jangan langsung hide di blur, beri delay
      input.addEventListener('blur', () => setTimeout(() => box.classList.add('hidden'), 180));
    }
    setupAutocomplete('lokasi_awal', 'suggestion-awal');
    setupAutocomplete('lokasi_tujuan', 'suggestion-tujuan');

    // Inisialisasi peta Leaflet
    var map = L.map('map').setView([-6.914744, 107.60981], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Proses pencarian trayek DIMODIFIKASI
    document.getElementById('formCari').onsubmit = function(e) {
      e.preventDefault();
      const awal = document.getElementById('lokasi_awal').value;
      const tujuan = document.getElementById('lokasi_tujuan').value;
      if (!awal || !tujuan) {
        document.getElementById('hasil').innerHTML = `<div class="text-red-600 mt-3">Isi lokasi awal dan tujuan!</div>`;
        return;
      }
      
      document.getElementById('hasil').innerHTML = `<div class="text-gray-500 mt-3">Mencari rute...</div>`;
      
      // URL AJAX DIMODIFIKASI untuk mencari rute
      const searchUrl = `<?php echo e(route('api.rute.search')); ?>?awal=${encodeURIComponent(awal)}&tujuan=${encodeURIComponent(tujuan)}`; // <-- Pastikan ini sudah benar
      
      fetch(searchUrl)
        .then(r => r.json())
        .then(data => {
          if (!data.length) {
            document.getElementById('hasil').innerHTML = `<div class="text-red-600 mt-3">Tidak ditemukan rute langsung.</div>`;
          } else {
            document.getElementById('hasil').innerHTML = data.map(angkot => `
              <div class="bg-white rounded-xl shadow p-4 mb-4 flex items-center space-x-4">
                <span class="px-3 py-1 rounded-full font-bold text-white ${angkot.kode_angkot.match(/A/i) ? 'bg-red-500' : 'bg-green-600'}">
                  Angkot ${angkot.kode_angkot}
                </span>
                <div class="flex-1">
                  <div class="text-sm text-gray-700">Rute: ${angkot.rute}</div>
                  <div class="flex items-center space-x-4 mt-1">
                    <span class="text-blue-700 font-semibold">Rp ${angkot.tarif}</span>
                    <span class="text-gray-500">${angkot.estimasi} menit</span>
                  </div>
                </div>
              </div>
            `).join('');
          }
        });
    };
  </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/navigasi/index.blade.php ENDPATH**/ ?>