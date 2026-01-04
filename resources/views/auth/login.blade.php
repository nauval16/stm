<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Smart Traffic</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white via-blue-50 to-blue-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <div class="w-full bg-white shadow px-6 py-4 flex items-center gap-3">
        <img src="{{ asset('img/logo1.jpg') }}" alt="Logo" class="h-10">
        <h1 class="text-xl font-bold text-blue-800">Smart Traffic - Bandung</h1>
    </div>

    <!-- LOGIN FORM -->
    <main class="flex-grow flex justify-center items-center px-4 py-16">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">

            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-blue-800 mb-1">Selamat Datang</h2>
                <p class="text-gray-600 text-sm">Silakan masuk untuk melanjutkan</p>
            </div>

            {{-- ALERT ERROR --}}
            @if (session('error'))
                <div class="mb-4 text-red-600 text-sm text-center">
                    {{ session('error') }}
                </div>
            @endif

            {{-- ALERT SUCCESS --}}
            @if (session('success'))
                <div class="mb-4 text-green-600 text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block mb-1 text-gray-700 font-medium">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    >
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 text-gray-700 font-medium">Password</label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    >
                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-700 text-white py-2 rounded-lg
                           hover:bg-blue-800 transition duration-300">
                    Login
                </button>
            </form>

            <div class="text-center mt-5 text-sm text-gray-700">
                Belum punya akun?
                <a href="{{ route('showRegister') }}" class="text-blue-700 hover:underline">
                    Daftar di sini
                </a>
            </div>

            <div class="text-center mt-2 text-sm">
                <a href=""
                   class="text-gray-500 hover:text-gray-800 hover:underline">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    @include('include.footer')

</body>
</html>
