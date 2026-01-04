<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Traffic Management - Kabupaten Bandung</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- NAVBAR --}}
    @php $activePage = 'beranda'; @endphp
    @include('include.navbar')

    {{-- HERO --}}
    <section class="bg-cover bg-center h-screen"
        style="background-image: url('{{ asset('img/bandung.jpg') }}');">
        <div class="flex justify-center items-center h-full bg-black bg-opacity-50">
            <div class="text-center text-white px-4">
                <h1 class="text-5xl font-bold mb-6">
                    Smart Traffic Management Kabupaten Bandung
                </h1>
                <p class="text-2xl mb-6">
                    Pantau kondisi lalu lintas & kirim pengaduan secara real-time
                </p>

                <a href="{{ url('/pengaduan') }}"
                   class="bg-blue-600 py-2 px-6 rounded-lg text-xl hover:bg-blue-700">
                    Pengaduan
                </a>

                <a href="{{ url('/cctv') }}"
                   class="bg-blue-600 py-2 px-6 rounded-lg text-xl hover:bg-blue-700">
                    Akses CCTV
                </a>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section class="py-16 px-6">
        <div class="max-w-screen-xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-blue-700 mb-8">
                Fitur Layanan Utama
            </h2>

            <div class="flex flex-wrap justify-center gap-12">
                <div class="bg-white p-10 rounded-lg shadow-md max-w-lg">
                    <h3 class="text-2xl font-semibold mb-4">Layanan CCTV</h3>
                    <p>
                        Pantau kondisi lalu lintas secara langsung melalui kamera
                        yang tersebar di Kabupaten Bandung.
                    </p>
                </div>

                <div class="bg-white p-10 rounded-lg shadow-md max-w-lg">
                    <h3 class="text-2xl font-semibold mb-4">Layanan Pengaduan</h3>
                    <p>
                        Laporkan kemacetan, banjir, atau jalan rusak secara online.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ULASAN --}}
    <section class="bg-gray-50 py-20">
        <h2 class="text-3xl font-extrabold text-blue-700 text-center mb-10">
            Ulasan Pengguna
        </h2>

        <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6 px-5">
            @forelse ($ulasan as $item)
                <div class="bg-white rounded-2xl p-6 shadow">
                    <p class="italic mb-4">“{{ $item->deskripsi }}”</p>

                    <div class="flex items-center">
                        <img
                            src="{{ asset('uploads/profil/'.$item->user->foto_profil) }}"
                            class="h-12 w-12 rounded-full mr-4">

                        <div>
                            <h6 class="font-semibold">{{ $item->user->nama }}</h6>
                            <p class="text-xs text-gray-400">
                                {{ $item->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-3 flex">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $item->nilai ? 'text-yellow-400' : 'text-gray-300' }}">
                                ★
                            </span>
                        @endfor
                    </div>
                </div>
            @empty
                <p class="col-span-3 text-center">
                    Belum ada ulasan
                </p>
            @endforelse
        </div>

        <div class="text-center mt-10">
            <a href="{{ url('/ulasan') }}"
               class="px-5 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700">
                Berikan Ulasan
            </a>
        </div>
    </section>

    {{-- FOOTER --}}
    @include('include.footer')

</body>
</html>
