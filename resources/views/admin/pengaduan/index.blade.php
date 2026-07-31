@extends('admin.layouts.main')

@section('title', 'Kelola Pengaduan Masyarakat - Admin STM')

@section('content')
<div class="container mx-auto px-4 pb-10">

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-bullhorn text-blue-600"></i> Kelola Pengaduan Masyarakat
            </h1>
            <p class="text-sm text-gray-500 mt-1">Pantau, proses, dan selesaikan laporan dari warga.</p>
        </div>
    </div>

    {{-- ================= MENUNGGU VERIFIKASI (PRIORITAS UTAMA) ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
        <div class="p-5 border-b border-gray-200 bg-amber-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center text-amber-600">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <h2 class="text-lg font-bold text-amber-800">
                Menunggu Verifikasi <span class="ml-2 bg-amber-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $menunggu->count() }}</span>
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 uppercase font-semibold text-xs">
                    <tr>
                        <th class="px-6 py-4">Pelapor</th>
                        <th class="px-6 py-4">Judul & Lokasi</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Lampiran</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($menunggu as $p)
                        <tr class="hover:bg-amber-50/30 transition">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $p->user->name }}</td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-900">{{ $p->judul }}</p>
                                <p class="text-xs text-gray-500 mt-0.5"><i class="fas fa-map-marker-alt text-red-400"></i> {{ Str::limit($p->lokasi, 40) }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-bold rounded-full bg-amber-100 text-amber-700 border border-amber-200">
                                    {{ strtoupper($p->statusTerakhir->status ?? 'MENUNGGU') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    @foreach ($p->lampiran->take(2) as $l)
                                        <img src="{{ asset('storage/' . $l->file_path) }}" class="h-10 w-12 object-cover rounded-md border border-gray-200 shadow-sm">
                                    @endforeach
                                    @if($p->lampiran->count() > 2)
                                        <div class="h-10 w-12 bg-gray-100 rounded-md flex items-center justify-center text-xs font-bold text-gray-500 border border-gray-200">
                                            +{{ $p->lampiran->count() - 2 }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.pengaduan.show', $p->id) }}"
                                   class="inline-flex items-center gap-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-blue-700 transition shadow-sm">
                                    Tinjau <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-400">
                                <i class="fas fa-check-circle text-3xl mb-2 text-gray-300"></i>
                                <p>Tidak ada pengaduan baru yang menunggu verifikasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ================= GRID PROSES & SELESAI ================= --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- DIPROSES --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="p-4 border-b border-gray-200 bg-blue-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                    <i class="fas fa-tools"></i>
                </div>
                <h2 class="text-base font-bold text-blue-800">Sedang Diproses</h2>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm text-left">
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($diproses as $p)
                            <tr class="hover:bg-blue-50/30">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-gray-800">{{ $p->judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->user->name }}</p>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="text-blue-600 hover:text-blue-800 text-xs font-bold underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-6 text-gray-400 text-sm">Belum ada pengaduan diproses.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- SELESAI --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
            <div class="p-4 border-b border-gray-200 bg-emerald-50 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <i class="fas fa-check-double"></i>
                </div>
                <h2 class="text-base font-bold text-emerald-800">Selesai / Ditolak</h2>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm text-left">
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($selesai as $p)
                            <tr class="hover:bg-emerald-50/30">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-gray-800">{{ $p->judul }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->user->name }}</p>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="text-emerald-600 hover:text-emerald-800 text-xs font-bold underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-6 text-gray-400 text-sm">Belum ada pengaduan selesai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection