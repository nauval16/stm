@extends('admin.layouts.main')

@section('title', 'Manajemen Data CCTV - Admin STM')

@section('content')
<div class="container mx-auto px-4 pb-10">

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-video text-blue-600"></i> Data CCTV Lalu Lintas
            </h1>
            <p class="text-sm text-gray-500 mt-1">Kelola tautan streaming dan informasi lokasi kamera pemantau.</p>
        </div>
        <a href="{{ route('admin.cctv.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 transition shadow-sm font-semibold text-sm">
            <i class="fas fa-plus"></i> Tambah CCTV
        </a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-sm rounded-2xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-700 uppercase text-xs font-bold tracking-wider border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Thumbnail</th>
                        <th class="px-6 py-4">Lokasi Jalan</th>
                        <th class="px-6 py-4 text-center">Tinjauan Kamera</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($cctv as $item)
                    <tr class="hover:bg-blue-50/50 transition">
                        <td class="px-6 py-4 text-gray-500 font-medium">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            @if($item->gambar)
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="h-16 w-24 object-cover rounded-lg border border-gray-200 shadow-sm">
                            @else
                                <div class="h-16 w-24 bg-gray-100 rounded-lg border border-gray-200 flex flex-col items-center justify-center text-gray-400 text-xs">
                                    <i class="fas fa-image mb-1"></i> No Image
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-gray-900">{{ $item->jalan->nama_jalan }}</p>
                            <p class="text-xs text-gray-500"><i class="fas fa-map-marker-alt text-red-400"></i> {{ $item->jalan->kecamatan ?? 'Kecamatan Tidak Diketahui' }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <button class="inline-flex items-center gap-1.5 bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-100 border border-indigo-200 transition lihat-cctv"
                                    data-url="{{ $item->link_akses }}">
                                <i class="fas fa-play-circle"></i> Putar CCTV
                            </button>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.cctv.edit', $item->id) }}"
                                   class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('admin.cctv.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Apakah kamu yakin ingin menghapus data kamera ini?')"
                                            class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-12 text-gray-400">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i class="fas fa-video-slash text-4xl text-gray-300"></i>
                                <p class="font-medium text-gray-500">Belum ada data CCTV yang ditambahkan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL LIVE CCTV (Desain Monitor) --}}
<div id="cctvModal" class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-80 backdrop-blur-sm hidden z-50 transition-opacity">
    <div class="bg-gray-800 w-full max-w-3xl rounded-2xl shadow-2xl p-5 border border-gray-700 mx-4">
        
        <div class="flex justify-between items-center mb-4">
            <div class="flex items-center gap-2 text-white">
                <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-pulse"></span>
                <h2 class="text-lg font-bold">Live Monitoring</h2>
            </div>
            <button id="closeModalIcon" class="text-gray-400 hover:text-white transition bg-gray-700 p-1.5 rounded-full">
                <i class="fas fa-times w-5 h-5 flex items-center justify-center"></i>
            </button>
        </div>

        <div class="aspect-video w-full bg-black rounded-xl overflow-hidden border border-gray-700">
            <video id="cctvPlayer" controls autoplay muted playsinline class="w-full h-full object-contain"></video>
        </div>

        <button id="closeModalBtn" class="mt-5 w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl transition shadow-md">
            Tutup Monitor
        </button>
    </div>
</div>

{{-- SCRIPT (Tetap Menggunakan Logika Aslimu) --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("cctvModal");
    const video = document.getElementById("cctvPlayer");
    const closeModalBtn = document.getElementById("closeModalBtn");
    const closeModalIcon = document.getElementById("closeModalIcon");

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

    const tutupModal = () => {
        video.pause();
        video.innerHTML = "";
        modal.classList.add("hidden");
    };

    closeModalBtn.addEventListener("click", tutupModal);
    closeModalIcon.addEventListener("click", tutupModal);
});
</script>
@endsection