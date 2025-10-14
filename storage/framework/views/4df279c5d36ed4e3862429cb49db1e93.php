<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Trayek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    
    <style>
        /* Fixed layout untuk menghindari taskbar */
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            height: 100vh;
            background: #f8fafc;
        }
        
        #map { 
            height: 100vh; 
            position: fixed;
            top: 0;
            right: 0;
            width: calc(100vw - 400px);
            z-index: 1;
        }
        
        .sidebar {
            background: linear-gradient(135deg, #ffffff 0%, #e2e8f0 100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 400px;
            overflow: hidden;
            z-index: 10;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .trayek-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e2e8f0;
        }
        
        .leaflet-routing-container {
            display: none;
        }
        
        /* Scrollable area yang tidak ketutup taskbar */
        .route-direction {
            max-height: calc(100vh - 500px);
            overflow-y: auto;
            padding-right: 8px;
        }
        
        .route-direction::-webkit-scrollbar {
            width: 6px;
        }
        
        .route-direction::-webkit-scrollbar-track {
            background: rgba(59, 130, 246, 0.1);
            border-radius: 3px;
        }
        
        .route-direction::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.4);
            border-radius: 3px;
        }
        
        .route-direction::-webkit-scrollbar-thumb:hover {
            background: rgba(59, 130, 246, 0.6);
        }
        
        .route-step {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(59, 130, 246, 0.1);
        }
        
        .route-step:last-child {
            border-bottom: none;
        }
        
        .step-dot {
            width: 10px;
            height: 10px;
            background: rgba(59, 130, 246, 0.7);
            border-radius: 50%;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .step-dot.terminal {
            background: #3b82f6;
            width: 12px;
            height: 12px;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.5);
        }
        
        /* Single direction toggle button */
        .direction-toggle {
            background: rgba(59, 130, 246, 0.1);
            color: #1e40af;
            border: 1px solid rgba(59, 130, 246, 0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 12px;
            cursor: pointer;
            width: 100%;
        }
        
        .direction-toggle:hover {
            background: rgba(59, 130, 246, 0.2);
            color: #1e40af;
            transform: translateY(-1px);
        }
        
        .direction-toggle:active {
            transform: translateY(0);
        }
        
        .scrollable-content {
            overflow-y: auto;
            height: calc(100vh - 220px);
        }
        
        .scrollable-content::-webkit-scrollbar {
            width: 4px;
        }
        
        .scrollable-content::-webkit-scrollbar-track {
            background: rgba(59, 130, 246, 0.1);
            border-radius: 2px;
        }
        
        .scrollable-content::-webkit-scrollbar-thumb {
            background: rgba(59, 130, 246, 0.3);
            border-radius: 2px;
        }
        
        .detail-container {
            height: calc(100vh - 280px);
            overflow-y: auto;
        }

        /* Header styling - CENTERED VERTIKAL */
        .header-section {
            background: rgb(0, 76, 197);
            color: white;
            display: flex;
            align-items: center; /* Center vertikal */
            height: 80px; /* Fixed height untuk konsistensi */
            padding: 0 24px; /* Horizontal padding aja */
        }

        
        /* Search styling */
        .search-section {
            background: rgba(59, 130, 246, 0.05);
            border-bottom: 1px solid rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar flex flex-col">
            <div class="flex items-center h-20 bg-blue-600 text-white px-6">
                <button onclick="handleBack()" class="text-white/80 hover:text-white transition mr-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </button>
                <h1 class="text-xl font-bold">Lihat Trayek Angkot</h1>
            </div>
            
            <!-- Search -->
            <div class="p-4 search-section">
                <div class="relative">
                    <input type="text" id="search-trayek" 
                           placeholder="Cari trayek..." 
                           class="w-full px-4 py-3 rounded-xl bg-white border border-blue-200 text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none">
                    <div class="absolute right-3 top-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Trayek List -->
            <div id="trayek-list" class="flex-1 scrollable-content p-4 space-y-3">
                <?php $__currentLoopData = $trayeks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trayek): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="trayek-card rounded-xl p-4 cursor-pointer hover:scale-105 transition-all duration-200 hover:shadow-lg"
                    onclick="selectTrayek('<?php echo e($trayek->idtrayek); ?>')">
                    <div class="flex items-center justify-between">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-blue-600">
                                <?php echo e($trayek->titik_awal); ?> - <?php echo e($trayek->titik_akhir); ?>

                            </h3>
                        </div>
                        
                        <div class="text-blue-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <!-- Detail View -->
            <div id="detail-view" class="hidden flex-1 flex flex-col">
                <!-- Container Visualisasi -->
                <div class="p-4 text-center border-b border-blue-100">
                    <div class="w-full h-40 flex items-center justify-center p-0 m-0">
                        <img id="trayek-image" 
                            src="" 
                            class="w-full h-40 object-contain m-0 p-0" 
                            style="background:transparent; box-shadow:none; border:none; border-radius:0;"
                            alt="Gambar trayek"> 
                    </div>
                </div>

                
                <!-- Single Direction Toggle Button -->
                <div class="p-4 border-b border-blue-100">
                    <button onclick="switchDirection()" class="direction-toggle">
                        <div class="flex items-center justify-center space-x-3">
                            <svg class="w-5 h-5 transition-transform duration-300" id="direction-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                            <div class="text-center">
                                <div class="text-xs text-blue-600/70 font-medium" id="direction-label">ARAH PERJALANAN</div>
                                <div class="font-semibold" id="direction-text">Stasiun Hall → Gunung Batu</div>
                            </div>
                        </div>
                    </button>
                </div>
                
                <!-- Route Steps Container -->
                <div class="flex-1 p-4 detail-container">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-xs text-blue-600/70 font-semibold">JALAN YANG DILALUI</div>
                        <div class="text-xs text-blue-600/70">
                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18"></path>
                            </svg>
                        </div>
                    </div>
                    <div id="route-steps" class="route-direction">
                        <!-- Steps akan diisi via JavaScript -->
                    </div>
                </div>
            </div>
        </aside>

        <!-- Map Container -->
        <main class="flex-1">
            <div id="map"></div>
            
            <!-- Loading Indicator -->
            <div id="map-loading" class="hidden absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white p-6 rounded-xl shadow-2xl z-50">
                <div class="flex items-center space-x-3">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span class="font-medium text-gray-700">Memuat rute...</span>
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    
    <script>
        let map, currentRoute;
        let currentTrayek = null;
        let currentDirection = 'berangkat';
        let isDetailView = false;
        
        // Initialize Map
        function initMap() {
            map = L.map('map').setView([-6.914744, 107.60981], 13);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
        }
        
        // Handle Back Button - Smart Navigation
        function handleBack() {
            if (isDetailView) {
                // Jika sedang di view detail, kembali ke daftar trayek (sudah benar)
                backToList();
            } else {
                // Jika sedang di daftar trayek, kembali ke Dashboard
                window.location.href = '<?php echo e(route("dashboard")); ?>'; // INI PERBAIKANNYA
            }
        }
        
        function backToList() {
            document.getElementById('trayek-list').classList.remove('hidden');
            document.getElementById('detail-view').classList.add('hidden');
            isDetailView = false;
            
            if (currentRoute) {
                map.removeControl(currentRoute);
                currentRoute = null;
            }
        }
        
        // Switch direction dengan animasi
        function switchDirection() {
            currentDirection = currentDirection === 'berangkat' ? 'pulang' : 'berangkat';
            
            // Animasi icon
            const icon = document.getElementById('direction-icon');
            icon.style.transform = 'rotate(180deg)';
            setTimeout(() => {
                icon.style.transform = 'rotate(0deg)';
            }, 150);
            
            if (currentTrayek) {
                updateDirectionText(currentTrayek);
                updateRouteSteps(currentTrayek);
                updateMapRoute(currentTrayek);
            }
        }
        
        // Update direction text dengan titik awal/akhir yang berubah
        function updateDirectionText(detail) {
            const directionText = document.getElementById('direction-text');
            if (currentDirection === 'berangkat') {
                directionText.textContent = `${detail.titik_awal} → ${detail.titik_akhir}`;
            } else {
                directionText.textContent = `${detail.titik_akhir} → ${detail.titik_awal}`;
            }
        }
        
        // Simple geocoding tanpa caching (sesuai permintaan)
        async function geocodeAddress(address) {
            try {
                // Rate limiting untuk Nominatim
                await new Promise(resolve => setTimeout(resolve, 1000));
                
                const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address + ', Bandung, Indonesia')}&limit=1&countrycodes=id`);
                const data = await response.json();
                
                if (data && data.length > 0) {
                    const lat = parseFloat(data[0].lat);
                    const lng = parseFloat(data[0].lon);
                    
                    // Validasi area Bandung
                    if (lat >= -7.2 && lat <= -6.7 && lng >= 107.3 && lng <= 107.8) {
                        console.log(`Geocoded ${address}:`, [lat, lng]);
                        return { lat, lng };
                    }
                }
                
                // Fallback ke koordinat Bandung tengah
                console.log(`Fallback coordinates for ${address}`);
                return { lat: -6.914744, lng: 107.60981 };
                
            } catch (error) {
                console.error('Geocoding error:', error);
                return { lat: -6.914744, lng: 107.60981 };
            }
        }
        
        // Select Trayek Function
        async function selectTrayek(idtrayek) {
            try {
                document.getElementById('map-loading').classList.remove('hidden');
                
                // URL AJAX DIUBAH KE RUTE LARAVEL
                const url = `<?php echo e(url('/trayek')); ?>/${idtrayek}`;
                
                const response = await fetch(url);
                const detail = await response.json();
                currentTrayek = detail;
                isDetailView = true;
                document.getElementById('trayek-list').classList.add('hidden');
                document.getElementById('detail-view').classList.remove('hidden');
                currentDirection = 'berangkat';
                updateDirectionText(detail);
                updateRouteSteps(detail);
                await updateMapRoute(detail);

                // Ganti gambar trayek
                const trayekImage = document.getElementById('trayek-image');
                if (trayekImage && detail.gambar) {
                    // Baris ini yang paling penting
                    trayekImage.src = `<?php echo e(asset('images')); ?>/${detail.gambar}`;
                    
                    trayekImage.alt = `Gambar trayek ${detail.idtrayek}`;
                }

                document.getElementById('map-loading').classList.add('hidden');
            } catch (error) {
                console.error('Error loading trayek:', error);
                document.getElementById('map-loading').classList.add('hidden');
                alert('Gagal memuat rute. Silakan coba lagi.');
            }
        }

        
        // Update route steps - PASTIKAN TERMINAL TERDETEKSI
        // Update route steps - DENGAN WARNA HIJAU/MERAH
        function updateRouteSteps(detail) {
            const routeStepsContainer = document.getElementById('route-steps');
            const jalanArray = currentDirection === 'berangkat' ? 
                detail.jalan_berangkat_array : detail.jalan_pulang_array;
            
            console.log(`Updating ${currentDirection} steps:`, jalanArray);
            
            if (jalanArray && jalanArray.length > 0) {
                routeStepsContainer.innerHTML = jalanArray.map((jalan, index) => {
                    // Deteksi terminal
                    const isTerminal = jalan.toLowerCase().includes('terminal') || 
                                    jalan.toLowerCase().includes('stasiun') ||
                                    index === 0 || 
                                    index === jalanArray.length - 1;
                    
                    // Warna berdasarkan posisi: hijau untuk awal, merah untuk akhir
                    let dotColor = 'rgba(59, 130, 246, 0.7)'; // Default biru
                    let textColor = 'text-gray-700';
                    
                    if (index === 0) {
                        // Titik awal - HIJAU
                        dotColor = '#22c55e';
                        textColor = 'text-green-700 font-semibold';
                    } else if (index === jalanArray.length - 1) {
                        // Titik akhir - MERAH
                        dotColor = '#ef4444';
                        textColor = 'text-red-700 font-semibold';
                    } else if (isTerminal) {
                        // Terminal di tengah - tetap biru tapi bold
                        dotColor = '#3b82f6';
                        textColor = 'text-blue-700 font-semibold';
                    }
                    
                    return `
                        <div class="route-step">
                            <div class="step-dot" style="background-color: ${dotColor}; ${index === 0 || index === jalanArray.length - 1 ? 'width: 12px; height: 12px; box-shadow: 0 0 8px rgba(0,0,0,0.3);' : ''}"></div>
                            <div class="text-sm ${textColor}">${jalan}</div>
                        </div>
                    `;
                }).join('');
            } else {
                routeStepsContainer.innerHTML = `
                    <div class="text-gray-500 text-sm text-center py-4">
                        Data rute ${currentDirection} tidak tersedia
                    </div>
                `;
            }
        }

                
        // Update map route tanpa caching
        async function updateMapRoute(detail) {
            if (currentRoute) {
                map.removeControl(currentRoute);
            }
            
            // Show geocoding progress
            const loadingEl = document.getElementById('map-loading');
            loadingEl.classList.remove('hidden');
            loadingEl.querySelector('span').textContent = 'Mencari koordinat...';
            
            // Tentukan start dan end berdasarkan direction
            let startPoint, endPoint;
            if (currentDirection === 'berangkat') {
                startPoint = detail.titik_awal;
                endPoint = detail.titik_akhir;
            } else {
                startPoint = detail.titik_akhir;
                endPoint = detail.titik_awal;
            }
            
            console.log(`Routing from ${startPoint} to ${endPoint}`);
            
            const startCoord = await geocodeAddress(startPoint);
            loadingEl.querySelector('span').textContent = 'Menghitung rute...';
            
            const endCoord = await geocodeAddress(endPoint);
            
            if (startCoord && endCoord) {
                const waypoints = [
                    L.latLng(startCoord.lat, startCoord.lng),
                    L.latLng(endCoord.lat, endCoord.lng)
                ];
                
                currentRoute = L.Routing.control({
                    waypoints: waypoints,
                    routeWhileDragging: false,
                    addWaypoints: false,
                    createMarker: function(i, waypoint, n) {
                        const isStart = i === 0;
                        const isEnd = i === n - 1;
                        
                        return L.marker(waypoint.latLng, {
                            icon: L.divIcon({
                                className: 'custom-marker',
                                html: `<div style="background: ${isStart ? '#22c55e' : isEnd ? '#ef4444' : '#3b82f6'}; 
                                              width: 14px; height: 14px; border-radius: 50%; 
                                              border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.4);"></div>`,
                                iconSize: [20, 20],
                                iconAnchor: [10, 10]
                            })
                        });
                    },
                    lineOptions: {
                        styles: [
                            // Outline putih
                            {
                                color: 'white',
                                weight: 10,
                                opacity: 0.8
                            },
                            // Garis utama
                            {
                                color: currentDirection === 'berangkat' ? '#3b82f6' : '#ef4444',
                                weight: 6,
                                opacity: 1
                            }
                        ]
                    },
                    router: L.Routing.osrmv1({
                        serviceUrl: 'https://router.project-osrm.org/route/v1'
                    })
                }).addTo(map);
            }
            
            loadingEl.classList.add('hidden');
        }
        
        // Search functionality
        document.getElementById('search-trayek').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const trayekCards = document.querySelectorAll('.trayek-card');
            
            trayekCards.forEach(card => {
                const trayekText = card.textContent.toLowerCase();
                if (trayekText.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
        
        window.addEventListener('DOMContentLoaded', () => {
            initMap();
        });
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Laravel\ngangkot\resources\views/trayek/index.blade.php ENDPATH**/ ?>