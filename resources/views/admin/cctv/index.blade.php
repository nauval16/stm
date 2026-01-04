@extends('admin.layouts.main')

@section('title', 'Data CCTV')

@section('content')
<div class="p-6">

    <div class="flex justify-between mb-6">
        <h1 class="text-2xl font-bold">Data CCTV</h1>
        <a href="{{ route('admin.cctv.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah CCTV
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Jalan</th>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3">Link Akses</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cctv as $item)
                <tr class="border-t">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">{{ $item->jalan->nama_jalan }}</td>
                    <td class="px-4 py-3">
                        @if($item->gambar)
                            <img src="{{ asset('storage/'.$item->gambar) }}"
                                 class="w-20 rounded">
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <button
                            class="px-4 py-2 bg-green-600 text-white rounded lihat-cctv"
                            data-url="{{ $item->link_akses }}">
                            ▶ Lihat CCTV
                        </button>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('admin.cctv.edit', $item->id) }}"
                           class="text-yellow-600 mr-2">Edit</a>

                        <form action="{{ route('admin.cctv.destroy', $item->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Hapus data CCTV?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

   {{-- MODAL LIVE CCTV --}}
<div id="cctvModal"
     class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 hidden z-50">

    <div class="bg-white w-full max-w-2xl rounded-xl shadow-lg p-5">

        <h2 class="text-xl font-bold mb-4">Live Streaming CCTV</h2>

        <video id="cctvPlayer"
               controls autoplay muted playsinline
               class="w-full rounded bg-black">
        </video>

        <button id="closeModal"
                class="mt-4 w-full bg-red-500 text-white py-2 rounded">
            Tutup
        </button>
    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("cctvModal");
    const video = document.getElementById("cctvPlayer");
    const closeModal = document.getElementById("closeModal");

    document.querySelectorAll(".lihat-cctv").forEach(btn => {
        btn.addEventListener("click", () => {
            const url = btn.dataset.url;

            video.innerHTML = "";
            const source = document.createElement("source");
            source.src = url;
            source.type = "application/x-mpegURL";
            video.appendChild(source);

            video.load();
            video.play();
            modal.classList.remove("hidden");
        });
    });

    closeModal.addEventListener("click", () => {
        video.pause();
        video.innerHTML = "";
        modal.classList.add("hidden");
    });
});
</script>
@endsection