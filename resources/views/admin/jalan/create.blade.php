@extends('admin.layouts.main')

@section('title', 'Tambah Data Jalan')

@section('content')
<div class="p-6 max-w-xl">

    <h1 class="text-2xl font-bold mb-6">Tambah Data Jalan</h1>

    <form method="POST"
      action="{{ route('admin.jalan.store') }}"
      class="space-y-4 bg-white p-6 rounded-lg shadow">

    @csrf

    {{-- Nama Jalan --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Nama Jalan</label>
        <input type="text" name="nama_jalan"
               class="w-full border rounded px-3 py-2"
               placeholder="Contoh: Jl. Ahmad Yani">
    </div>

    {{-- Kecamatan --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Kecamatan</label>
        <input type="text" name="kecamatan"
               class="w-full border rounded px-3 py-2"
               placeholder="Contoh: Batam Kota">
    </div>

    {{-- Kondisi Jalan --}}
    <div>
        <label class="block text-sm font-semibold mb-1">Kondisi Jalan</label>
        <select name="kondisi_id"
                class="w-full border rounded px-3 py-2">
            <option value="">-- Pilih Kondisi --</option>
            @foreach($kondisi as $k)
                <option value="{{ $k->id }}">
                    {{ $k->kondisi }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Koordinat --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold mb-1">Latitude</label>
            <input type="text" name="latitude"
                   class="w-full border rounded px-3 py-2"
                   placeholder="-1.1234567">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Longitude</label>
            <input type="text" name="longitude"
                   class="w-full border rounded px-3 py-2"
                   placeholder="104.1234567">
        </div>
    </div>

    {{-- Button --}}
    <div class="flex gap-3 pt-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>

        <a href="{{ route('admin.jalan.index') }}"
           class="px-4 py-2 border rounded hover:bg-gray-100">
            Kembali
        </a>
    </div>
</form>


</div>
@endsection
