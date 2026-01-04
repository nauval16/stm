@extends('admin.layouts.main')

@section('title', 'Edit Data Jalan')

@section('content')
<div class="p-6 max-w-xl">

    <h1 class="text-2xl font-bold mb-6">Edit Data Jalan</h1>

    <form method="POST"
          action="{{ route('admin.jalan.update', $jalan->id) }}"
          class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Nama Jalan --}}
        <div>
            <label class="block mb-1 font-medium">Nama Jalan</label>
            <input type="text" name="nama_jalan"
                   value="{{ old('nama_jalan', $jalan->nama_jalan) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Kecamatan --}}
        <div>
            <label class="block mb-1 font-medium">Kecamatan</label>
            <input type="text" name="kecamatan"
                   value="{{ old('kecamatan', $jalan->kecamatan) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Kondisi Jalan --}}
        <div>
            <label class="block mb-1 font-medium">Kondisi Jalan</label>
            <select name="kondisi_id" class="w-full border rounded px-3 py-2">
                @foreach($kondisi as $k)
                    <option value="{{ $k->id }}"
                        {{ $jalan->kondisi_id == $k->id ? 'selected' : '' }}>
                        {{ $k->kondisi }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Latitude --}}
        <div>
            <label class="block mb-1 font-medium">Latitude</label>
            <input type="text" name="latitude"
                   value="{{ old('latitude', $jalan->latitude) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Longitude --}}
        <div>
            <label class="block mb-1 font-medium">Longitude</label>
            <input type="text" name="longitude"
                   value="{{ old('longitude', $jalan->longitude) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Action --}}
        <div class="flex gap-3 pt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('admin.jalan.index') }}"
               class="px-4 py-2 border rounded hover:bg-gray-100">
               Kembali
            </a>
        </div>
    </form>

</div>
@endsection
