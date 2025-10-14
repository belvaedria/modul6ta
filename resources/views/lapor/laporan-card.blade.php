<details class="bg-white rounded-lg p-4 shadow border {{ $laporan->status == 'Sudah Direspons' ? 'border-green-200' : 'border-red-200' }}">
    <summary class="font-bold cursor-pointer {{ $laporan->status == 'Sudah Direspons' ? 'text-green-700' : 'text-blue-700' }}">
        Laporan untuk: {{ $laporan->tujuan_keluhan }}
    </summary>
    <div class="mt-4 text-gray-700 text-sm space-y-2 border-t pt-3">
        <p><strong>Status:</strong> <span class="{{ $laporan->status == 'Sudah Direspons' ? 'text-green-600' : 'text-red-600' }} font-semibold">{{ $laporan->status }}</span></p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($laporan->tgl_keluhan)->isoFormat('dddd, D MMMM YYYY - HH:mm') }}</p>
        <p><strong>Isi Keluhan:</strong> {{ $laporan->isi_keluhan }}</p>
        @if($laporan->lampiran)
            <p><strong>Lampiran:</strong> 
                <a href="{{ Storage::url($laporan->lampiran) }}" target="_blank">Lihat Lampiran</a>
            </p>
        @else
            <p><strong>Lampiran:</strong> Tidak ada</p>
        @endif
    </div>
</details>