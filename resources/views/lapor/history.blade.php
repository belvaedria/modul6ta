@extends('layouts.app')

@section('title', 'Riwayat Laporan')

@push('styles')
<style>
  .tab-button.active { background-color: #3b82f6; color: white; }
  .tab-button:not(.active):hover { background-color: #dbeafe; }
  .laporan-content.hidden { display: none; }
</style>
@endpush

@section('content')
<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
    <h2 class="text-3xl font-bold text-blue-700 text-center mb-6">Riwayat Lapor Dinas</h2>

    <div class="flex bg-blue-100 rounded-full p-1 mb-6">
        <button id="tabSemua" class="tab-button active flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentSemua', this)">
            Semua ({{ count($semuaLaporan) }})
        </button>
        <button id="tabSudahDirespons" class="tab-button flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentSudahDirespons', this)">
            Direspons ({{ count($laporanSudahDirespons) }})
        </button>
        <button id="tabBelumDirespons" class="tab-button flex-1 py-2 px-4 rounded-full font-semibold transition" onclick="showTab('contentBelumDirespons', this)">
            Belum Direspons ({{ count($laporanBelumDirespons) }})
        </button>
    </div>

    <div id="contentSemua" class="laporan-content space-y-4">
        @forelse ($semuaLaporan as $laporan)
            @include('lapor.partials.laporan-card', ['laporan' => $laporan])
        @empty
            <p class="text-center text-gray-500 py-4">Anda belum pernah membuat laporan.</p>
        @endforelse
    </div>

    <div id="contentSudahDirespons" class="laporan-content space-y-4 hidden">
         @forelse ($laporanSudahDirespons as $laporan)
            @include('lapor.partials.laporan-card', ['laporan' => $laporan])
        @empty
            <p class="text-center text-gray-500 py-4">Tidak ada laporan yang sudah direspons.</p>
        @endforelse
    </div>

    <div id="contentBelumDirespons" class="laporan-content space-y-4 hidden">
        @forelse ($laporanBelumDirespons as $laporan)
            @include('lapor.laporan-card', ['laporan' => $laporan])
            @empty
            <p class="text-center text-gray-500 py-4">Semua laporan Anda sudah direspons.</p>
        @endforelse
    </div>
  </div>
  <div class="text-center mt-6">
    <a href="{{ route('lapor.create') }}" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md transition">
        Buat Laporan Baru
    </a>
  </div>
</main>
@endsection

@push('scripts')
<script>
  function showTab(tabId, element) {
    document.querySelectorAll('.laporan-content').forEach(tab => tab.classList.add('hidden'));
    document.getElementById(tabId).classList.remove('hidden');

    document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
    element.classList.add('active');
  }
</script>
@endpush