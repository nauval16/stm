@extends('admin.layouts.main')

@section('title', 'Tambah Data Jalan - Admin Smart Traffic')

@push('styles')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<style>
    #map { height: 350px; }
</style>
@endpush

@section('content')
<div class="p-6 max-w-4xl mx-auto">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Tambah Titik Jalan Baru</h1>
        <p class="text-sm text-gray-500 mt-1">Isi informasi jalan dan klik langsung pada peta untuk menentukan titik koordinat lokasi.</p>
    </div>

    <form method="POST"
          action="{{ route('admin.jalan.store') }}"
          class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Nama Jalan --}}
            <div>
                <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Nama Jalan</label>
                <input type="text" name="nama_jalan"
                       value="{{ old('nama_jalan') }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Contoh: Jl. Raya Bojongsoang" required>
            </div>

            {{-- Kecamatan --}}
            <div>
                <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Kecamatan</label>
                <input type="text" name="kecamatan"
                       value="{{ old('kecamatan') }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                       placeholder="Contoh: Baleendah" required>
            </div>
        </div>

        {{-- Kondisi Jalan --}}
        <div>
            <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Kondisi Jalan</label>
            <select name="kondisi_id"
                    class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white" required>
                <option value="">-- Pilih Kondisi Jalan --</option>
                @foreach($kondisi as $k)
                    <option value="{{ $k->id }}" {{ old('kondisi_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->kondisi }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- PETA INTERAKTIF UNTUK PILIH KOORDINAT --}}
        <div>
            <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Pilih Titik Lokasi di Peta</label>
            <p class="text-xs text-gray-500 mb-2">Klik atau geser penanda (*marker*) pada peta untuk mendapatkan titik koordinat akurat.</p>
            <div id="map" class="rounded-xl border border-gray-300 z-10"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Latitude --}}
            <div>
                <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Latitude</label>
                <input type="text" id="latitude" name="latitude"
                       value="{{ old('latitude') }}"
                       class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-mono" placeholder="Contoh: -6.984800" readonly required>
            </div>

            {{-- Longitude --}}
            <div>
                <label class="block mb-1.5 font-semibold text-gray-700 text-sm">Longitude</label>
                <input type="text" id="longitude" name="longitude"
                       value="{{ old('longitude') }}"
                       class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-2.5 text-sm font-mono" placeholder="Contoh: 107.589500" readonly required>
            </div>
        </div>

        {{-- Button --}}
        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition shadow-sm">
                Simpan Data Jalan
            </button>

            <a href="{{ route('admin.jalan.index') }}"
               class="px-6 py-2.5 border border-gray-300 rounded-xl font-semibold text-sm text-gray-700 hover:bg-gray-50 transition">
                Kembali
            </a>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Titik pusat awal di sekitar wilayah Kabupaten Bandung (Baleendah/Bojongsoang)
        let defaultLat = -6.9848;
        let defaultLng = 107.5895;

        // Inisialisasi Peta
        const map = L.map('map').setView([defaultLat, defaultLng], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Buat Marker yang bisa digeser
        let marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        // Fungsi untuk memperbarui input latitude & longitude
        function updateInputs(latlng) {
            document.getElementById('latitude').value = latlng.lat.toFixed(6);
            document.getElementById('longitude').value = latlng.lng.toFixed(6);
        }

        // Jalankan sekali di awal agar input terisi default
        updateInputs(marker.getLatLng());

        // Event saat peta diklik
        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng);
        });

        // Event saat marker digeser (drag)
        marker.on('dragend', function (e) {
            updateInputs(e.target.getLatLng());
        });
    });
</script>
@endpush