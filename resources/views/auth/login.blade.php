@extends('layouts.user-main')

@section('title', 'Masuk - Smart Traffic Management Kab. Bandung')

@section('content')
<div class="flex-grow flex justify-center items-center px-4 py-16">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-200 w-full max-w-md p-8 md:p-10">

        <div class="text-center mb-8">
            <div class="inline-flex w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl items-center justify-center text-2xl font-bold mb-4 shadow-sm">
                <i class="fas fa-lock"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-1">Selamat Datang Kembali</h2>
            <p class="text-gray-500 text-sm">Masuk untuk mengakses layanan pemantauan dan pengaduan.</p>
        </div>

        {{-- ALERT ERROR --}}
        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm text-center font-medium">
                {{ session('error') }}
            </div>
        @endif

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl text-sm text-center font-medium">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                @error('email')
                    <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-1.5 text-sm font-bold text-gray-700">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-300 text-gray-900 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                @error('password')
                    <p class="text-xs text-red-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white font-bold py-3.5 rounded-xl hover:bg-blue-700 transition shadow-md text-sm mt-2">
                Login
            </button>
        </form>

        <div class="text-center mt-6 text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('showRegister') }}" class="text-blue-600 font-bold hover:underline ml-1">
                Daftar di sini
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