<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Layanan - Smart Traffic Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- NAVBAR --}}
    @php $activePage = 'layanan'; @endphp
    @include('include.navbar')

    {{-- HERO --}}
    <section class="bg-gradient-to-br from-blue-200 to-blue-100 py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <h1 class="text-4xl font-extrabold text-blue-900 mb-6">
                    Layanan Smart Traffic Management
                </h1>
                <p class="text-gray-700 text-lg mb-6">
                    Platform terintegrasi untuk akses informasi lalu lintas dan
                    pelaporan masalah di Kabupaten Bandung.
                </p>
                <div class="flex gap-4">
                    <a href="{{ url('/cctv') }}"
                       class="bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-800">
                        Akses CCTV
                    </a>
                    <a href="{{ url('/pengaduan') }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Kirim Pengaduan
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                <img src="{{ asset('img/layanan.png') }}"
                     alt="Ilustrasi Layanan"
                     class="w-full max-w-md rounded-lg shadow-xl" />
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold text-blue-800 mb-4">
                    Fitur Unggulan
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Fitur layanan yang mendukung transparansi, respons cepat,
                    dan keterlibatan masyarakat.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- CCTV --}}
                <div class="bg-gray-50 rounded-lg shadow-lg p-8">
                    <h4 class="text-xl font-semibold text-center mb-2">
                        Pemantauan CCTV
                    </h4>
                    <p class="text-center text-gray-600">
                        Pantau kondisi lalu lintas secara real-time dari berbagai titik.
                    </p>
                </div>

                {{-- Pengaduan --}}
                <div class="bg-gray-50 rounded-lg shadow-lg p-8">
                    <h4 class="text-xl font-semibold text-center mb-2">
                        Pelaporan Pengaduan
                    </h4>
                    <p class="text-center text-gray-600">
                        Laporkan jalan rusak, banjir, atau kemacetan secara digital.
                    </p>
                </div>

                {{-- Rute --}}
                <div class="bg-gray-50 rounded-lg shadow-lg p-8">
                    <h4 class="text-xl font-semibold text-center mb-2">
                        Rute Alternatif
                    </h4>
                    <p class="text-center text-gray-600">
                        Sistem memberi rekomendasi rute terbaik berdasarkan kondisi lalu lintas.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-blue-800 py-12">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h2 class="text-3xl font-bold mb-4">
                Bersama Kita Wujudkan Lalu Lintas yang Aman
            </h2>
            <p class="mb-6">
                Laporkan setiap masalah dan bantu menciptakan mobilitas yang lebih baik.
            </p>
            <a href="{{ url('/pengaduan') }}"
               class="bg-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                Laporkan Sekarang
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    @include('include.footer')

</body>
</html>
