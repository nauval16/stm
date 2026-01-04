@extends('admin.layouts.main')

@section('title', 'Tambah CCTV')

@section('content')
<div class="p-6 max-w-xl">

    <h1 class="text-2xl font-bold mb-6">Tambah Data CCTV</h1>

    <form method="POST"
          action="{{ route('admin.cctv.store') }}"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf

        <select name="jalan_id" class="w-full border rounded px-3 py-2">
            <option value="">-- Pilih Jalan --</option>
            @foreach($jalan as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jalan }}</option>
            @endforeach
        </select>

        <input type="file" name="gambar"
               class="w-full border rounded px-3 py-2">

        <input type="text" name="link_akses"
               placeholder="Link Streaming CCTV"
               class="w-full border rounded px-3 py-2">

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
            <a href="{{ route('admin.cctv.index') }}"
               class="px-4 py-2 border rounded">
               Kembali
            </a>
        </div>
    </form>

</div>
@endsection
