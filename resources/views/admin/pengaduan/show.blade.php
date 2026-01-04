@extends('admin.layouts.main')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Detail Pengaduan
    </h1>

    <a href="{{ route('admin.pengaduan.index') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
        ← Kembali
    </a>
</div>


<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    

    {{-- INFORMASI PENGADUAN --}}
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold mb-4 text-blue-700">
            Informasi Pengaduan
        </h2>

        <div class="space-y-3">
            <p><strong>Judul:</strong> {{ $pengaduan->judul }}</p>
            <p><strong>Deskripsi:</strong> {{ $pengaduan->deskripsi }}</p>
            <p><strong>Lokasi:</strong> {{ $pengaduan->lokasi }}</p>
            <p><strong>Jalan:</strong> {{ $pengaduan->jalan->nama_jalan ?? '-' }}</p>
            <p><strong>Tanggal Lapor:</strong> {{ $pengaduan->created_at->format('d M Y H:i') }}</p>
        </div>

        <hr class="my-6">

        {{-- LAMPIRAN --}}
        <h3 class="text-lg font-semibold mb-3 text-gray-700">
            Lampiran Pengaduan
        </h3>

        @if($pengaduan->lampiran->count())
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($pengaduan->lampiran as $lampiran)
                    <a href="{{ asset('storage/' . $lampiran->file_path) }}" target="_blank">
                        <img src="{{ asset('storage/' . $lampiran->file_path) }}"
                             class="rounded shadow hover:scale-105 transition object-cover h-32 w-full">
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">Tidak ada lampiran</p>
        @endif
    </div>

    {{-- PANEL SAMPING --}}
    <div class="space-y-6">

        {{-- DATA PELAPOR --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-4">
                Data Pelapor
            </h3>

            <div class="space-y-2">
                <p><strong>Nama:</strong> {{ $pengaduan->user->name }}</p>
                <p><strong>NIK:</strong> {{ $pengaduan->user->nik }}</p>
                <p><strong>Email:</strong> {{ $pengaduan->user->email }}</p>
                <p><strong>No. Telp:</strong> {{ $pengaduan->user->notelp }}</p>
            </div>
        </div>

        {{-- STATUS TERKINI --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-4">
                Status Terkini
            </h3>

            @php
                $statusTerakhir = $pengaduan->status->first();
            @endphp

            <span class="px-4 py-2 rounded-full text-white text-sm
                @if($statusTerakhir?->status === 'menunggu') bg-yellow-500
                @elseif($statusTerakhir?->status === 'diproses') bg-blue-500
                @elseif($statusTerakhir?->status === 'selesai') bg-green-600
                @else bg-red-500 @endif
            ">
                {{ ucfirst($statusTerakhir?->status ?? 'Belum ada status') }}
            </span>

            <p class="text-sm text-gray-600 mt-3">
                {{ $statusTerakhir?->deskripsi }}
            </p>
        </div>

        {{-- UPDATE STATUS --}}
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-700 mb-4">
                Update Status
            </h3>

            <form method="POST"
                  action="{{ route('admin.pengaduan.status', $pengaduan->id) }}"
                  class="space-y-3">
                @csrf

                <select name="status"
                        class="w-full border rounded px-3 py-2">
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>

                <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                    Simpan Status
                </button>
            </form>
        </div>
    </div>
</div>

{{-- TIMELINE STATUS --}}
<div class="bg-white rounded-lg shadow p-6 mt-8">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">
        Riwayat Status Pengaduan
    </h2>

    <ol class="relative border-l border-blue-300 ml-4">
        @foreach($pengaduan->status as $s)
            <li class="mb-6 ml-6">
                <span class="absolute -left-3 flex items-center justify-center w-6 h-6 bg-blue-500 rounded-full ring-4 ring-white"></span>
                <h3 class="font-semibold capitalize">{{ $s->status }}</h3>
                <p class="text-sm text-gray-600">{{ $s->deskripsi }}</p>
                <time class="text-xs text-gray-400">
                    {{ $s->created_at->format('d M Y H:i') }}
                </time>
            </li>
        @endforeach
    </ol>
</div>
@endsection
