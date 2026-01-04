@extends('admin.layouts.main')

@section('title', 'Pengaduan Kelola Admin')

@section('content')
    <div class="container">

        <h4 class="mb-4 fw-bold">📢 Kelola Pengaduan Masyarakat</h4>

        {{-- ================= MENUNGGU ================= --}}
        <div class="bg-white rounded-lg shadow mb-10">
            <div class="p-4 border-b bg-yellow-50">
                <h2 class="text-xl font-semibold text-yellow-700">
                    Pengaduan Menunggu Verifikasi
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-yellow-100 text-yellow-800 uppercase text-xs font-semibold">
                            <th class="px-5 py-3">Pelapor</th>
                            <th class="px-5 py-3">Judul</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Lampiran</th>
                            <th class="px-5 py-3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($menunggu as $p)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-5 py-4">{{ $p->user->name }}</td>
                                <td class="px-5 py-4 font-semibold">{{ $p->judul }}</td>
                                <td class="px-5 py-4">{{ $p->lokasi }}</td>

                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-500 text-white">
                                        {{ strtoupper($p->statusTerakhir->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ($p->lampiran as $l)
                                            <a href="{{ asset('storage/' . $l->file_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $l->file_path) }}"
                                                    class="h-20 w-full object-cover rounded shadow">
                                            </a>
                                        @endforeach
                                    </div>
                                </td>

                                <td class="px-5 py-3 space-x-2">
                                    <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                                        class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-gray-400">
                                    Tidak ada pengaduan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ================= PROSES & SELESAI ================= --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- DIPROSES --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b bg-blue-50">
                    <h2 class="text-xl font-semibold text-blue-700">
                        Pengaduan Diproses
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-blue-100 text-blue-800 uppercase text-xs font-semibold">
                                <th class="px-5 py-3">Pelapor</th>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Lampiran</th>
                                <th class="px-5 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($diproses as $p)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-5 py-4">{{ $p->user->name }}</td>
                                    <td class="px-5 py-4 font-semibold">{{ $p->judul }}</td>

                                    <td class="px-5 py-4">
                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach ($p->lampiran as $l)
                                                <img src="{{ asset('storage/' . $l->file_path) }}"
                                                    class="h-16 w-full object-cover rounded">
                                            @endforeach
                                        </div>
                                    </td>

                                    <td class="px-5 py-3 space-x-2">
                                    <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                                        class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        Detail
                                    </a>
                                </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-6 text-gray-400">
                                        Data kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- SELESAI --}}
            <div class="bg-white rounded-lg shadow">
                <div class="p-4 border-b bg-green-50">
                    <h2 class="text-xl font-semibold text-green-700">
                        Pengaduan Selesai
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="bg-green-100 text-green-800 uppercase text-xs font-semibold">
                                <th class="px-5 py-3">Pelapor</th>
                                <th class="px-5 py-3">Judul</th>
                                <th class="px-5 py-3">Lampiran</th>
                                <th class="px-5 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($selesai as $p)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-5 py-4">{{ $p->user->name }}</td>
                                    <td class="px-5 py-4 font-semibold">{{ $p->judul }}</td>
                                    <td class="px-5 py-4">
                                        <div class="grid grid-cols-2 gap-2">
                                            @foreach ($p->lampiran as $l)
                                                <img src="{{ asset('storage/' . $l->file_path) }}"
                                                    class="h-16 w-full object-cover rounded">
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 space-x-2">
                                    <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                                        class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                        Detail
                                    </a>
                                </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-6 text-gray-400">
                                        Data kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
