<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Traffic - Live CCTV Kabupaten Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@latest"></script>
</head>
<body class="bg-gray-100 min-h-screen">

{{-- NAVBAR --}}
@include('include.navbar', ['activePage' => 'cctv'])

{{-- HERO --}}
<section class="relative bg-cover bg-center text-white text-center py-32"
         style="background-image: url('{{ asset('img/image-bj.jpg') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="container mx-auto relative">
        <h1 class="text-5xl font-bold mb-4">Pantauan CCTV Kabupaten Bandung</h1>
        <p class="text-lg max-w-2xl mx-auto">
            Akses real-time berbagai lokasi strategis di wilayah Kabupaten Bandung.
        </p>
    </div>
</section>

{{-- LIST CCTV --}}
<section class="py-20 px-6">
   <div class="text-center mb-16">
    <h2 class="text-4xl font-extrabold text-blue-800 mb-4">
        Pantauan & Informasi Lalu Lintas
    </h2>

    <p class="text-gray-600 max-w-3xl mx-auto mb-10">
        Selain memantau kondisi jalan melalui CCTV secara real-time, Anda juga dapat
        mengetahui titik kemacetan, banjir, serta memperoleh rekomendasi rute terbaik
        berdasarkan kondisi lalu lintas terkini di Kabupaten Bandung.
    </p>

    <!-- INFO BOX -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">

        <!-- CCTV -->
        <div class="bg-white border border-blue-100 rounded-xl p-6 shadow hover:shadow-lg transition">
            <div class="flex justify-center mb-4 text-blue-700">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M4 6h11a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Live CCTV</h3>
            <p class="text-gray-600 text-sm">
                Pantau kondisi lalu lintas secara langsung di berbagai titik strategis.
            </p>
        </div>

        <!-- TITIK RAWAN -->
        <div class="bg-white border border-blue-100 rounded-xl p-6 shadow hover:shadow-lg transition">
            <div class="flex justify-center mb-4 text-blue-700">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 8v4l3 3M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Titik Macet & Banjir</h3>
            <p class="text-gray-600 text-sm">
                Ketahui lokasi rawan kemacetan dan banjir berdasarkan laporan dan data lapangan.
            </p>
        </div>

        <!-- RUTE -->
        <div class="bg-white border border-blue-100 rounded-xl p-6 shadow hover:shadow-lg transition">
            <div class="flex justify-center mb-4 text-blue-700">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 20l-5.447-2.724A1 1 0 013 16.382V7.618a1 1 0 01.553-.894L9 4m6 16l5.447-2.724A1 1 0 0021 16.382V7.618a1 1 0 00-.553-.894L15 4m0 16V4m-6 0v16"/>
                </svg>
            </div>
            <h3 class="font-semibold text-lg mb-2">Rekomendasi Rute</h3>
            <p class="text-gray-600 text-sm">
                Pilih tujuan dan dapatkan rute terbaik sesuai kondisi jalan saat ini.
            </p>
        </div>
    </div>

    <!-- CTA -->
    <div class="mt-10">
        <a href=""
           class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 px-6 rounded-xl transition">
            Dapatkan Rute Terbaik
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>
</div>


    {{-- GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto px-4">

        @foreach ($cctvs as $cctv)
            <div class="bg-white shadow-md rounded-lg overflow-hidden transform hover:scale-105 transition">

                <div class="relative">
                    <img src="{{ asset('storage/'.$cctv->gambar) }}"
                         alt="{{ $cctv->jalan->nama_jalan }}"
                         class="w-full h-48 object-cover">

                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>

                    <div class="absolute bottom-0 left-0 p-4">
                        <h3 class="text-lg font-bold text-white">
                            {{ $cctv->jalan->nama_jalan }}
                        </h3>
                    </div>
                </div>

                <div class="p-6 text-center">
                    <p class="text-gray-600">
                        {{ $cctv->jalan->nama_jalan }},
                        {{ $cctv->jalan->kecamatan }}
                    </p>

                    <button
                        class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center justify-center gap-2 lihat-cctv mx-auto"
                        data-url="{{ $cctv->link_akses }}">

                        ▶ Lihat CCTV
                    </button>
                </div>
            </div>
        @endforeach

    </div>
</section>

{{-- MODAL --}}
<div id="cctvModal"
     class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 hidden z-50">
    <div class="bg-white p-4 rounded-xl shadow-xl w-full max-w-lg">

        <h2 class="text-xl font-bold mb-3">Live CCTV</h2>

        <video id="cctvPlayer" controls autoplay muted playsinline
               class="w-full rounded-lg bg-black"></video>

        <button id="closeModal"
                class="mt-4 w-full px-4 py-2 bg-red-500 text-white rounded-lg">
            Tutup
        </button>
    </div>
</div>

{{-- FOOTER --}}
@include('include.footer')

{{-- SCRIPT --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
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

</body>
</html>
