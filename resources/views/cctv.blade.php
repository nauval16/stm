@extends('layouts.user-main')

@section('title', 'Live CCTV - Smart Traffic Bandung')

@php $activePage = 'cctv'; @endphp

@section('content')
    {{-- HERO SECTION --}}
    <section class="relative bg-cover bg-center py-28 md:py-36"
             style="background-image: url('{{ asset('img/image-bj.jpg') }}');">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/90 to-gray-900/80"></div>
        
        <div class="container mx-auto px-6 relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold mb-6 tracking-tight">
                Pantauan CCTV <span class="text-blue-300">Kabupaten Bandung</span>
            </h1>
            <p class="text-lg md:text-xl max-w-2xl mx-auto text-gray-200 font-light leading-relaxed">
                Akses real-time kondisi lalu lintas di berbagai lokasi strategis. Pantau kemacetan dan hindari rute yang tergenang air secara langsung.
            </p>
        </div>
    </section>

    {{-- INFO SECTION (Desain Modern Rapi) --}}
    <section class="py-12 px-6 -mt-10 relative z-20">
        <div class="max-w-5xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M4 6h11a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base mb-1">Live Real-time</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Pantau arus lalu lintas secara langsung tanpa jeda dari pusat kontrol.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start gap-4">
                    <div class="w-12 h-12 bg-red-50 text-red-500 rounded-xl flex-shrink-0 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3M12 2a10 10 0 100 20 10 10 0 000-20z"/></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-base mb-1">Deteksi Dini</h3>
                        <p class="text-gray-500 text-sm leading-relaxed">Ketahui lokasi akurat titik rawan kemacetan dan genangan banjir.</p>
                    </div>
                </div>
            </div>

            <!-- BANNER RUTE CERDAS -->
            <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-gray-200 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V7.618a1 1 0 01.553-.894L9 4m6 16l5.447-2.724A1 1 0 0021 16.382V7.618a1 1 0 00-.553-.894L15 4m0 16V4m-6 0v16"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Rute Cerdas & Peringatan</h3>
                        <p class="text-gray-500 text-sm mt-0.5">Hindari kemacetan dengan rekomendasi jalur alternatif teraman secara otomatis.</p>
                    </div>
                </div>
                <div class="flex-shrink-0 w-full md:w-auto">
                    <a href="{{ url('/rute') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 bg-blue-600 text-white font-semibold px-6 py-3 rounded-xl hover:bg-blue-700 transition shadow-sm text-sm">
                        Cek Rute Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- GRID CCTV --}}
    <section class="py-12 px-6 flex-1">
        <div class="max-w-7xl mx-auto">
            <div class="mb-8 border-b pb-4">
                <h2 class="text-3xl font-extrabold text-gray-900">Daftar Kamera</h2>
                <p class="text-gray-500 mt-1">Pilih kamera untuk memulai pemantauan</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($cctvs as $cctv)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col">
                        <div class="relative h-56 overflow-hidden bg-gray-200">
                            <img src="{{ asset('storage/'.$cctv->gambar) }}" alt="{{ $cctv->jalan->nama_jalan }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center border border-white/20">
                                <span class="w-2 h-2 bg-red-500 rounded-full mr-2 animate-pulse"></span> LIVE
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent opacity-80"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="text-xl font-bold truncate">{{ $cctv->jalan->nama_jalan }}</h3>
                                <p class="text-gray-300 text-sm flex items-center gap-1 mt-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    {{ $cctv->jalan->kecamatan }}
                                </p>
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-end">
                            <button class="w-full py-3 bg-blue-50 text-blue-700 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition duration-300 flex items-center justify-center gap-2 lihat-cctv shadow-sm"
                                    data-url="{{ $cctv->link_akses }}" data-title="{{ $cctv->jalan->nama_jalan }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                                Putar Kamera
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-gray-500 bg-white rounded-2xl border border-gray-200 border-dashed">
                        <p class="text-lg font-medium">Belum ada data CCTV yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- MODAL PLAYER --}}
    <div id="cctvModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 backdrop-blur-sm hidden z-50 transition-opacity">
        <div class="bg-gray-900 p-5 rounded-2xl shadow-2xl w-full max-w-3xl mx-4 border border-gray-800">
            <div class="flex justify-between items-center mb-4">
                <div class="flex items-center gap-2 text-white">
                    <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-pulse"></span>
                    <h2 id="modalTitle" class="text-lg font-bold">Live Camera</h2>
                </div>
                <button id="closeModal" class="text-gray-400 hover:text-white transition p-1.5 bg-gray-800 rounded-full">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="aspect-video w-full bg-black rounded-xl overflow-hidden">
                <video id="cctvPlayer" controls autoplay muted playsinline class="w-full h-full object-contain"></video>
            </div>
            <button id="closeModalBtn" class="mt-4 w-full py-3 bg-red-500 text-white font-semibold rounded-xl hover:bg-red-600 transition shadow-md">
                Tutup Pemutar
            </button>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const modal = document.getElementById("cctvModal");
        const video = document.getElementById("cctvPlayer");
        const closeModal = document.getElementById("closeModal");
        const closeModalBtn = document.getElementById("closeModalBtn");
        const modalTitle = document.getElementById("modalTitle");

        document.querySelectorAll(".lihat-cctv").forEach(btn => {
            btn.addEventListener("click", () => {
                const url = btn.dataset.url;
                const title = btn.dataset.title;

                modalTitle.innerText = title || "Live CCTV";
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

        const tutupModalAksi = () => {
            video.pause();
            video.innerHTML = "";
            modal.classList.add("hidden");
        };

        closeModal.addEventListener("click", tutupModalAksi);
        closeModalBtn.addEventListener("click", tutupModalAksi);
        
        modal.addEventListener("click", (e) => {
            if (e.target === modal) tutupModalAksi();
        });
    });
</script>
@endpush