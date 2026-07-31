@extends('admin.layouts.main')

@section('title', 'Edit Data CCTV - Admin STM')

@section('content')
<div class="container mx-auto px-4 pb-10 max-w-3xl">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Kamera CCTV</h1>
        <p class="text-sm text-gray-500 mt-1">Perbarui lokasi, gambar thumbnail, atau tautan streaming kamera.</p>
    </div>

    <form method="POST" action="{{ route('admin.cctv.update', $cctv->id) }}" enctype="multipart/form-data" 
          class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-200 space-y-6">
        @csrf
        @method('PUT')

        {{-- Pilihan Lokasi Jalan --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> Lokasi Jalan / Titik Kamera
            </label>
            <select name="jalan_id" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition" required>
                @foreach($jalan as $j)
                    <option value="{{ $j->id }}" {{ $cctv->jalan_id == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jalan }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Pratinjau Gambar & Upload Baru --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-image text-blue-500 mr-1"></i> Gambar Thumbnail
            </label>
            
            <div class="flex flex-col sm:flex-row gap-4 items-start">
                @if($cctv->gambar)
                    <div class="flex-shrink-0">
                        <p class="text-xs font-semibold text-gray-500 mb-1">Gambar Saat Ini:</p>
                        <img src="{{ asset('storage/'.$cctv->gambar) }}" class="w-40 h-28 object-cover rounded-xl border border-gray-200 shadow-sm">
                    </div>
                @endif

                <div class="flex-1 w-full">
                    <p class="text-xs font-semibold text-gray-500 mb-1">Upload Gambar Baru (Opsional):</p>
                    <input type="file" name="gambar" accept="image/*"
                           class="w-full bg-gray-50 border border-gray-300 text-gray-700 rounded-xl px-4 py-2.5 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                </div>
            </div>
        </div>

        {{-- Link Akses CCTV (HLS/M3U8) --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-2">
                <i class="fas fa-link text-indigo-500 mr-1"></i> Tautan Streaming (URL Akses)
            </label>
            <input type="text" name="link_akses" value="{{ $cctv->link_akses }}"
                   class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none transition font-mono" required>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex items-center gap-3 pt-6 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-700 transition shadow-sm">
                <i class="fas fa-save mr-1"></i> Update Data Kamera
            </button>
            <a href="{{ route('admin.cctv.index') }}" class="px-6 py-2.5 border border-gray-300 rounded-xl font-bold text-sm text-gray-700 hover:bg-gray-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection