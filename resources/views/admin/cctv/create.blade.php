@extends('admin.layouts.main')

@section('title', 'Tambah Data CCTV - Admin STM')

@section('content')
<div class="container mx-auto px-4 pb-10 max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Data Kamera CCTV</h1>
        <p class="text-sm text-gray-500 mt-1">Integrasikan kamera pemantau baru ke dalam sistem peta lalu lintas.</p>
    </div>

    <form method="POST" action="{{ route('admin.cctv.store') }}" enctype="multipart/form-data" 
          class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200 space-y-6">
        @csrf

        {{-- Pilihan Lokasi Jalan --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> Lokasi Jalan / Titik Kamera
            </label>
            <select name="jalan_id" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" required>
                <option value="">-- Pilih Titik Jalan yang Tersedia --</option>
                @foreach($jalan as $j)
                    <option value="{{ $j->id }}">{{ $j->nama_jalan }}</option>
                @endforeach
            </select>
            <p class="text-xs text-gray-500 mt-1.5">*Pastikan titik jalan sudah didaftarkan terlebih dahulu di menu Data Jalan.</p>
        </div>

        {{-- Upload Gambar Thumbnail --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-image text-blue-500 mr-1"></i> Gambar Thumbnail (Opsional)
            </label>
            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl bg-gray-50 hover:bg-gray-100 transition">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 justify-center">
                        <label for="file-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            <span>Upload sebuah file</span>
                            <input id="file-upload" name="gambar" type="file" class="sr-only" accept="image/*">
                        </label>
                        <p class="pl-1">atau drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                </div>
            </div>
        </div>

        {{-- Link Akses CCTV (HLS/M3U8) --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-link text-indigo-500 mr-1"></i> Tautan Streaming (URL Akses)
            </label>
            <input type="text" name="link_akses" 
                   placeholder="Contoh: https://server.com/stream.m3u8" 
                   class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition font-mono" required>
            <p class="text-xs text-gray-500 mt-1.5">*Gunakan format URL stream HLS (.m3u8) agar kompatibel dengan pemutar video sistem.</p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-700 transition shadow-sm">
                <i class="fas fa-save mr-1"></i> Simpan Data Kamera
            </button>
            <a href="{{ route('admin.cctv.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection