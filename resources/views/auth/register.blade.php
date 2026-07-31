@extends('layouts.user-main')

@section('title', 'Daftar Akun - Smart Traffic Management Kab. Bandung')

@section('content')
<div class="flex justify-center items-center py-12 px-4">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-200 w-full max-w-lg p-8 md:p-10">

        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl items-center justify-center text-2xl font-bold mb-4 shadow-sm">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-1">Daftar Akun Baru</h2>
            <p class="text-gray-500 text-sm">Lengkapi data diri Anda untuk mulai berpartisipasi dalam sistem.</p>
        </div>

        {{-- ERROR VALIDATION --}}
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside space-y-1 font-medium">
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
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- NIK -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">NIK (Nomor Induk Kependudukan)</label>
                <input type="text" name="nik" value="{{ old('nik') }}" required placeholder="16 digit NIK KTP"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Jenis Kelamin</label>
                <select name="jenis_kelamin" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <!-- Nomor Telepon -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Nomor Telepon / WhatsApp</label>
                <input type="text" name="notelp" value="{{ old('notelp') }}" required placeholder="08xxxxxxxxxx"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- Foto Profil -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Foto Profil (Opsional)</label>
                <input type="file" name="foto" accept="image/*"
                       class="w-full px-4 py-2 bg-gray-50 border border-gray-300 text-gray-700 rounded-xl text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
            </div>

            <!-- Email -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- Password -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Password</label>
                <input type="password" name="password" required placeholder="Minimal 8 karakter"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required placeholder="Ulangi password"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
            </div>

            <!-- LEVEL (DEFAULT USER) -->
            <input type="hidden" name="level" value="user">

            <button type="submit"
                class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl hover:bg-blue-700 transition shadow-md text-sm mt-4">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-6 text-sm text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline ml-1">
                Login di sini
            </a>
        </div>

        <div class="text-center mt-4 text-sm">
            <a href="{{ url('/') }}" class="text-gray-400 hover:text-gray-700 transition font-medium">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection