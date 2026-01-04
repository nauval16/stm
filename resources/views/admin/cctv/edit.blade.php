@extends('admin.layouts.main')

@section('title', 'Edit CCTV')

@section('content')
<div class="p-6 max-w-xl">

    <h1 class="text-2xl font-bold mb-6">Edit Data CCTV</h1>

    <form method="POST"
          action="{{ route('admin.cctv.update', $cctv->id) }}"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @method('PUT')

        <select name="jalan_id" class="w-full border rounded px-3 py-2">
            @foreach($jalan as $j)
                <option value="{{ $j->id }}"
                    {{ $cctv->jalan_id == $j->id ? 'selected' : '' }}>
                    {{ $j->nama_jalan }}
                </option>
            @endforeach
        </select>

        @if($cctv->gambar)
            <img src="{{ asset('storage/'.$cctv->gambar) }}"
                 class="w-32 rounded">
        @endif

        <input type="file" name="gambar"
               class="w-full border rounded px-3 py-2">

        <input type="text" name="link_akses"
               value="{{ $cctv->link_akses }}"
               class="w-full border rounded px-3 py-2">

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Update
            </button>
            <a href="{{ route('admin.cctv.index') }}"
               class="px-4 py-2 border rounded">
               Kembali
            </a>
        </div>
    </form>

</div>
@endsection
