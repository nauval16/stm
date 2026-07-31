@extends('admin.layouts.main')

@section('title', 'Manajemen Data Jalan - Admin Smart Traffic')

@section('content')
<div class="container mx-auto">

    <!-- HEADER PAGE -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Titik Jalan & Rawan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data koordinat jalan, status kemacetan, dan wilayah kecamatan.</p>
        </div>
        <a href="{{ route('admin.jalan.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm font-semibold text-sm">
            <i class="fas fa-plus"></i> Tambah Titik Jalan
        </a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- TABEL DATA JALAN --}}
    <div class="bg-white shadow-sm rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama Jalan</th>
                        <th class="px-6 py-4">Kecamatan</th>
                        <th class="px-6 py-4">Kondisi / Status</th>
                        <th class="px-6 py-4">Koordinat (Lat, Lng)</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($jalan as $item)
                    <tr class="hover:bg-blue-50/50 transition">
                        <td class="px-6 py-4 text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">
                            {{ $item->nama_jalan }}
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 px-3 py-1 rounded-lg text-xs font-semibold">
                                <i class="fas fa-map-marker-alt text-gray-400"></i> {{ $item->kecamatan }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $kondisiText = $item->kondisi->kondisi ?? '-';
                                $isBanjir = str_contains(strtolower($kondisiText), 'banjir') || str_contains(strtolower($kondisiText), 'genangan');
                                $badgeColor = $isBanjir ? 'bg-red-100 text-red-700 border-red-200' : 'bg-amber-100 text-amber-700 border-amber-200';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $badgeColor }}">
                                {{ $kondisiText }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-500">
                            {{ $item->latitude ?? '-' }}, <br>{{ $item->longitude ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.jalan.edit', $item->id) }}"
                                   class="px-3 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg font-semibold text-xs transition flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('admin.jalan.destroy', $item->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus data titik jalan ini?')"
                                            class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded-lg font-semibold text-xs transition flex items-center gap-1">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-12 text-gray-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-road text-4xl text-gray-300"></i>
                                <p class="font-medium text-gray-500">Belum ada data titik jalan yang tersimpan.</p>
                                <a href="{{ route('admin.jalan.create') }}" class="text-blue-600 text-sm font-semibold hover:underline mt-1">+ Tambah data sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection