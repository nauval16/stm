<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Traffic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-white via-blue-50 to-blue-100 min-h-screen font-sans">

    <!-- NAVBAR -->
    <div class="w-full bg-white shadow px-6 py-4 flex items-center gap-3">
        <img src="{{ asset('img/logo1.jpg') }}" alt="Logo" class="h-10">
        <h1 class="text-xl font-bold text-blue-800">Smart Traffic - Bandung</h1>
    </div>

    <!-- REGISTER FORM -->
    <div class="flex justify-center items-center py-20 px-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">

            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-blue-800 mb-1">Daftar Akun</h2>
                <p class="text-gray-600 text-sm">
                    Isi data berikut untuk membuat akun baru
                </p>
            </div>

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="mb-4 text-red-600 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- NIK -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        NIK
                    </label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Jenis Kelamin
                    </label>
                    <select name="jenis_kelamin" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>

                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Nomor Telepon
                    </label>
                    <input type="text" name="notelp" value="{{ old('notelp') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Foto Profil -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Foto Profil
                    </label>
                    <input type="file" name="foto"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Email -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Password
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block mb-1 text-gray-700 font-medium">
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- LEVEL (DEFAULT USER) -->
                <input type="hidden" name="level" value="user">

                <button type="submit"
                    class="w-full bg-blue-700 text-white py-2 rounded-lg hover:bg-blue-800 transition">
                    Register
                </button>
            </form>

            <div class="text-center mt-4 text-sm text-gray-700">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-700 hover:underline">
                    Login di sini
                </a>
            </div>

            <div class="text-center mt-2 text-sm">
                <a href="" class="text-gray-500 hover:underline">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    @include('include.footer')

</body>

</html>
