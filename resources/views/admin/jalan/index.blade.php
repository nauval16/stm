@extends('admin.layouts.main')

@section('title', 'CRUD Data Jalan')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Jalan</h1>
        <a href="{{ route('admin.jalan.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Jalan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-600 uppercase">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Jalan</th>
                    <th class="px-4 py-3">Kecamatan</th>
                    <th class="px-4 py-3">Kondisi</th>
                    <th class="px-4 py-3">Koordinat</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jalan as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 font-semibold">{{ $item->nama_jalan }}</td>
                    <td class="px-4 py-3">{{ $item->kecamatan }}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded text-xs bg-blue-100 text-blue-700">
                            {{ $item->kondisi->kondisi ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-500">
                        {{ $item->latitude ?? '' }},
                        {{ $item->longitude ?? '' }}
                    </td>
                    <td class="px-4 py-3 text-center space-x-2">
                        <a href="{{ route('admin.jalan.edit', $item->id) }}"
                           class="text-yellow-600 hover:underline">
                           Edit
                        </a>

                        <form action="{{ route('admin.jalan.destroy', $item->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data?')"
                                    class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-500">
                        Data jalan belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
