@extends('admin.layouts.main')

@section('title', 'Profil Admin')

@section('content')

{{-- HERO PROFILE --}}
<div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 text-white shadow-lg mb-10">
    <div class="flex flex-col md:flex-row items-center gap-8">
        
        {{-- Avatar --}}
        <div class="relative">
            <img src="{{ auth()->user()->foto_profil 
                ? asset('storage/' . auth()->user()->foto_profil)
                : asset('img/default-avatar.png') }}"
                class="w-32 h-32 rounded-full border-4 border-white shadow-lg object-cover">

            <span class="absolute bottom-1 right-1 bg-green-500 w-4 h-4 rounded-full border-2 border-white"></span>
        </div>

        {{-- Info --}}
        <div class="flex-1">
            <h2 class="text-3xl font-bold">{{ auth()->user()->name }}</h2>
            <p class="opacity-90 mt-1">
                Administrator Smart Traffic Management
            </p>

            <div class="flex flex-wrap gap-3 mt-4">
                <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                    👮 Admin
                </span>
                <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                    🚦 Traffic Control
                </span>
                <span class="bg-white/20 px-3 py-1 rounded-full text-sm">
                    🏙️ Smart City
                </span>
            </div>
        </div>

        {{-- Action --}}
        <div>
            <a href="#"
               class="bg-white text-blue-600 font-semibold px-5 py-2 rounded-lg shadow hover:bg-blue-100 transition">
                ✏️ Edit Profil
            </a>
        </div>
    </div>
</div>

{{-- STATISTIC --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
    <div class="bg-white rounded-xl p-6 shadow text-center">
        <p class="text-sm text-gray-500">Total Pengaduan Ditangani</p>
        <h3 class="text-3xl font-bold text-blue-600 mt-2">{{ $totalPengaduan ?? 0 }}</h3>
    </div>

    <div class="bg-white rounded-xl p-6 shadow text-center">
        <p class="text-sm text-gray-500">Jalan Terdata</p>
        <h3 class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalJalan ?? 0 }}</h3>
    </div>

    <div class="bg-white rounded-xl p-6 shadow text-center">
        <p class="text-sm text-gray-500">CCTV Aktif</p>
        <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $totalCctv ?? 0 }}</h3>
    </div>

    <div class="bg-white rounded-xl p-6 shadow text-center">
        <p class="text-sm text-gray-500">Bergabung Sejak</p>
        <h3 class="text-lg font-semibold text-gray-700 mt-2">
            {{ auth()->user()->created_at->format('d M Y') }}
        </h3>
    </div>
</div>

{{-- DETAIL & ACTIVITY --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    {{-- ACCOUNT INFO --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            Informasi Akun
        </h3>

        <div class="space-y-4 text-sm">
            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Nama</span>
                <span class="font-semibold">{{ auth()->user()->name }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Email</span>
                <span class="font-semibold">{{ auth()->user()->email }}</span>
            </div>

            <div class="flex justify-between border-b pb-2">
                <span class="text-gray-500">Role</span>
                <span class="font-semibold text-blue-600">Administrator</span>
            </div>

            <div class="flex justify-between">
                <span class="text-gray-500">Status</span>
                <span class="text-green-600 font-semibold">Aktif</span>
            </div>
        </div>
    </div>

    {{-- ACTIVITY --}}
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            Aktivitas Terakhir
        </h3>

        <ul class="space-y-4 text-sm">
            <li class="flex gap-3">
                <span class="text-blue-500">✔</span>
                <div>
                    Login ke sistem
                    <p class="text-gray-500 text-xs">Hari ini</p>
                </div>
            </li>

            <li class="flex gap-3">
                <span class="text-green-500">✔</span>
                <div>
                    Mengelola data pengaduan
                    <p class="text-gray-500 text-xs">Hari ini</p>
                </div>
            </li>

            <li class="flex gap-3">
                <span class="text-indigo-500">✔</span>
                <div>
                    Update data CCTV
                    <p class="text-gray-500 text-xs">Kemarin</p>
                </div>
            </li>
        </ul>
    </div>

</div>

@endsection
