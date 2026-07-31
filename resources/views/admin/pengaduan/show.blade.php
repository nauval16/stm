@extends('admin.layouts.main')

@section('title', 'Detail Pengaduan - Admin STM')

@section('content')
<div class="container mx-auto px-4 pb-10 max-w-7xl">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Pengaduan #{{ $pengaduan->id }}</h1>
            <p class="text-sm text-gray-500 mt-1">Dilaporkan pada {{ $pengaduan->created_at->format('d M Y, H:i') }} WIB</p>
        </div>
        <a href="{{ route('admin.pengaduan.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-xl shadow-sm hover:bg-gray-50 transition font-semibold text-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- KOLOM KIRI (INFORMASI UTAMA) --}}
        <div class="lg:col-span-2 space-y-6">
            
            {{-- KONTEN PENGADUAN --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-start justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-900">{{ $pengaduan->judul }}</h2>
                    @php
                        $statusTerakhir = $pengaduan->status->first()?->status ?? 'menunggu';
                        $statusColor = match($statusTerakhir) {
                            'menunggu' => 'bg-amber-100 text-amber-700 border-amber-200',
                            'diproses' => 'bg-blue-100 text-blue-700 border-blue-200',
                            'selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                            'ditolak' => 'bg-red-100 text-red-700 border-red-200',
                            default => 'bg-gray-100 text-gray-700 border-gray-200'
                        };
                    @endphp
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold border uppercase tracking-wider {{ $statusColor }}">
                        {{ $statusTerakhir }}
                    </span>
                </div>

                <div class="prose prose-sm max-w-none text-gray-600 mb-6">
                    <p class="leading-relaxed whitespace-pre-wrap">{{ $pengaduan->deskripsi }}</p>
                </div>

                <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 space-y-3">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt text-red-500 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Detail Lokasi</p>
                            <p class="text-sm text-gray-600">{{ $pengaduan->lokasi }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-road text-gray-500 mt-1"></i>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Titik Jalan Terkait</p>
                            <p class="text-sm text-gray-600">{{ $pengaduan->jalan->nama_jalan ?? 'Tidak dikaitkan dengan jalan spesifik' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- LAMPIRAN FOTO --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Bukti Lampiran</h3>
                
                @if($pengaduan->lampiran->count())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($pengaduan->lampiran as $lampiran)
                            <a href="{{ asset('storage/' . $lampiran->file_path) }}" target="_blank" class="group relative block overflow-hidden rounded-xl border border-gray-200">
                                <img src="{{ asset('storage/' . $lampiran->file_path) }}" class="w-full h-40 object-cover transition duration-300 group-hover:scale-110">
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition flex items-center justify-center">
                                    <i class="fas fa-external-link-alt text-white opacity-0 group-hover:opacity-100 text-xl"></i>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 bg-gray-50 rounded-xl border border-dashed border-gray-300 text-gray-400">
                        <i class="fas fa-image text-3xl mb-2"></i>
                        <p class="text-sm">Pelapor tidak menyertakan lampiran foto.</p>
                    </div>
                @endif
            </div>

            {{-- TIMELINE STATUS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2">Riwayat Tindak Lanjut</h2>

                <div class="relative border-l-2 border-gray-200 ml-4 space-y-8">
                    @forelse($pengaduan->status as $s)
                        <div class="relative pl-6">
                            <span class="absolute -left-[11px] top-1 flex items-center justify-center w-5 h-5 bg-blue-500 rounded-full ring-4 ring-white"></span>
                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <div class="flex justify-between items-start mb-1">
                                    <h3 class="font-bold text-gray-800 capitalize">{{ $s->status }}</h3>
                                    <time class="text-xs font-semibold text-gray-400 bg-white px-2 py-1 rounded shadow-sm border border-gray-100">
                                        {{ $s->created_at->format('d M Y, H:i') }}
                                    </time>
                                </div>
                                <p class="text-sm text-gray-600 mt-2 whitespace-pre-wrap">{{ $s->deskripsi ?: 'Tidak ada catatan tambahan.' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="pl-6 text-sm text-gray-500">Belum ada riwayat status.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- KOLOM KANAN (SIDEBAR) --}}
        <div class="space-y-6">

            {{-- FORM UPDATE STATUS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-blue-100 p-6 relative overflow-hidden">
                <!-- Garis aksen biru di atas -->
                <div class="absolute top-0 left-0 w-full h-1.5 bg-blue-500"></div>

                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2 mt-1">
                    <i class="fas fa-edit text-blue-500"></i> Update Tindak Lanjut
                </h3>

                <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan->id) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Pilih Status Baru</label>
        <select name="status" id="pilihStatus" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition cursor-pointer">
            <option value="menunggu">Menunggu Verifikasi</option>
            <option value="diproses">Sedang Diproses</option>
            <option value="selesai">Selesai Diperbaiki</option>
            <option value="ditolak">Ditolak / Batal</option>
        </select>
    </div>

    {{-- KOLOM UPLOAD BUKTI (Sembunyi secara default, muncul jika Selesai) --}}
    <div id="formBukti" class="hidden animate-fade-in-down">
        <label class="block text-sm font-bold text-emerald-600 mb-1.5">
            <i class="fas fa-camera"></i> Upload Foto Bukti Perbaikan
        </label>
        <input type="file" name="foto_bukti" accept="image/*"
               class="w-full bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl px-4 py-2 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 transition">
        <p class="text-xs text-emerald-600 mt-1">*Wajib diisi sebagai bukti transparansi ke warga.</p>
    </div>

    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Catatan / Pesan ke Pelapor</label>
        <textarea name="deskripsi" rows="3" placeholder="Contoh: Jalan telah selesai diaspal oleh tim Dinas PUPR..." 
                  class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-2.5 text-sm placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:outline-none transition"></textarea>
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm text-sm flex justify-center items-center gap-2">
        <i class="fas fa-paper-plane"></i> Kirim Update
    </button>
</form>

{{-- SCRIPT UNTUK MEMUNCULKAN FORM FOTO BUKTI --}}
<script>
    document.getElementById('pilihStatus').addEventListener('change', function() {
        const formBukti = document.getElementById('formBukti');
        if(this.value === 'selesai') {
            formBukti.classList.remove('hidden');
        } else {
            formBukti.classList.add('hidden');
        }
    });
</script>
            </div>

            {{-- DATA PELAPOR --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Identitas Pelapor</h3>
                
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-xl">
                        {{ substr($pengaduan->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $pengaduan->user->name }}</p>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded border border-gray-200">Terverifikasi</span>
                    </div>
                </div>

                <ul class="space-y-3 text-sm text-gray-600">
                    <li class="flex items-center gap-3"><i class="fas fa-id-card w-4 text-gray-400"></i> {{ $pengaduan->user->nik }}</li>
                    <li class="flex items-center gap-3"><i class="fas fa-envelope w-4 text-gray-400"></i> {{ $pengaduan->user->email }}</li>
                    <li class="flex items-center gap-3"><i class="fas fa-phone w-4 text-gray-400"></i> {{ $pengaduan->user->notelp }}</li>
                </ul>
            </div>

        </div>
    </div>
</div>
@endsection