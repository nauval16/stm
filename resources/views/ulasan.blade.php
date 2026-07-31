<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ulasan Pengguna - Smart Traffic Bandung</title>
  {{-- Favicon Logo STM --}}
    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white via-blue-50 to-blue-100 min-h-screen">

<!-- NAVBAR -->
<div class="w-full bg-white shadow px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-3">
        <!-- Logo & Judul -->
        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
            <img src="{{ asset('img/logo1.png') }}" alt="Logo" class="h-10">
            <span class="text-2xl font-bold text-blue-800">
                Smart Traffic - Bandung
            </span>
        </a>

  <div class="flex items-center gap-4">
    <a href="{{ url('/') }}" class="text-sm text-blue-700 hover:underline">
      ← Kembali ke Beranda
    </a>

    <div class="flex items-center gap-2">
      <img src="{{ asset('uploads/profil/'.auth()->user()->foto_profil) }}"
           class="w-9 h-9 rounded-full border">
      <span class="text-sm">{{ auth()->user()->name }}</span>
    </div>

  </div>
</div>

<!-- KONTEN -->
<div class="max-w-5xl mx-auto px-6 py-16">
  <h2 class="text-3xl font-bold text-center text-blue-800 mb-10">
    Ulasan Pengguna
  </h2>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

    <!-- DAFTAR ULASAN -->
    <div class="space-y-6">
      @foreach ($ulasanTerbaru as $u)
        <div class="bg-white p-6 rounded-xl shadow-md">
          <p class="text-blue-800 font-semibold">
            {{ $u->user->name }}
          </p>

          <p class="text-sm text-gray-600 mt-1 mb-2">
            "{{ $u->deskripsi }}"
          </p>

          <div class="flex justify-between text-xs text-gray-500">
            <span>⭐ {{ $u->nilai }}/5</span>
            <span>{{ $u->created_at->diffForHumans() }}</span>
          </div>
        </div>
      @endforeach
    </div>

    <!-- FORM ULASAN -->
    <div class="bg-white p-6 rounded-xl shadow-md">
      <h3 class="text-xl font-bold text-blue-800 mb-6 text-center">
        Kirim Ulasan Anda
      </h3>

      <form action="{{ route('ulasan.store') }}" method="POST">
        @csrf

        <div class="mb-4">
          <label class="block text-sm font-semibold mb-1">Ulasan</label>
          <textarea name="deskripsi" rows="4"
            class="w-full border rounded-lg px-4 py-2"
            placeholder="Bagikan pengalaman Anda" required></textarea>
        </div>

        <div class="mb-4">
          <label class="block text-sm font-semibold mb-1">Rating</label>
          <select name="rating"
            class="w-full border rounded-lg px-4 py-2" required>
            <option value="5">★★★★★ Sangat Baik</option>
            <option value="4">★★★★ Baik</option>
            <option value="3">★★★ Cukup</option>
            <option value="2">★★ Kurang</option>
            <option value="1">★ Sangat Buruk</option>
          </select>
        </div>

        <button
          class="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800">
          Kirim Ulasan
        </button>
      </form>
    </div>

  </div>
</div>

<!-- FOOTER -->
@include('include.footer')

</body>
</html>
