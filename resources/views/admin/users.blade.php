@extends('admin.layouts.main')

@section('title', 'Manajemen User')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Manajemen Pengguna</h1>
        <p class="text-gray-500 mt-1">Kelola data masyarakat dan akses akun sistem.</p>
    </div>
</div>

{{-- ALERT --}}
@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl font-medium flex items-center gap-3 shadow-sm">
        <i class="fas fa-check-circle text-emerald-500 text-xl"></i>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl font-medium flex items-center gap-3 shadow-sm">
        <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
        {{ session('error') }}
    </div>
@endif

{{-- STATISTIC --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fas fa-users"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Total Pengguna</p>
            <h2 class="text-3xl font-extrabold text-gray-900">{{ $totalUser }}</h2>
        </div>
    </div>

    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fas fa-user-check"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">User Aktif</p>
            <h2 class="text-3xl font-extrabold text-gray-900">{{ $userAktif }}</h2>
        </div>
    </div>

    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5">
        <div class="w-14 h-14 bg-red-50 text-red-600 rounded-2xl flex items-center justify-center text-2xl">
            <i class="fas fa-user-lock"></i>
        </div>
        <div>
            <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">User Diblokir</p>
            <h2 class="text-3xl font-extrabold text-gray-900">{{ $userNonAktif }}</h2>
        </div>
    </div>
</div>

{{-- SEARCH & FILTER --}}
<div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 mb-8">
    <form method="GET" class="w-full md:w-1/2">
        <div class="relative">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari berdasarkan nama atau email user..."
                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition text-sm font-medium">
        </div>
    </form>
</div>

{{-- USER CARDS (DESAIN CLEAN & RAPI) --}}
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse ($users as $u)
    <div class="bg-white rounded-2xl border border-gray-200 p-5 hover:shadow-lg transition-all duration-300 flex flex-col justify-between h-full">
        
        {{-- Bagian Atas: Info User --}}
        <div class="flex items-start gap-4 mb-5">
            {{-- PERBAIKAN PATH FOTO DI SINI --}}
            @if($u->foto_profil)
                <img src="{{ asset('uploads/profil/' . $u->foto_profil) }}" class="w-14 h-14 rounded-full object-cover border border-gray-200">
            @else
                <div class="w-14 h-14 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl border border-blue-200 flex-shrink-0">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
            @endif
            
            <div class="overflow-hidden flex-1">
                <h3 class="font-bold text-gray-900 text-lg truncate" title="{{ $u->name }}">{{ $u->name }}</h3>
                <p class="text-sm text-gray-500 truncate mb-2" title="{{ $u->email }}">{{ $u->email }}</p>
                
                {{-- Badges --}}
                <div class="flex flex-wrap gap-2">
                    <span class="bg-gray-100 text-gray-700 border border-gray-200 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                        {{ $u->level ?? 'USER' }}
                    </span>
                    
                    @if($u->is_active)
                        <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                            <i class="fas fa-check mr-1"></i> Aktif
                        </span>
                    @else
                        <span class="bg-red-50 text-red-600 border border-red-200 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                            <i class="fas fa-lock mr-1"></i> Diblokir
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bagian Bawah: Aksi & Laporan --}}
        <div class="border-t border-gray-100 pt-4 flex items-center justify-between mt-auto">
            <div class="text-sm text-gray-600">
                <span class="font-extrabold text-blue-600">{{ $u->pengaduan_count ?? 0 }}</span> Laporan
            </div>
            
            <div class="flex items-center gap-2">
                <a href="#" class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 hover:text-blue-600 rounded-lg text-sm font-bold transition">
                    Detail
                </a>
                
                @if($u->id !== auth()->id())
                    <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin merubah status akun ini?');">
                        @csrf
                        @if($u->is_active)
                            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-lg text-sm font-bold transition">
                                Blokir
                            </button>
                        @else
                            <button type="submit" class="px-4 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 rounded-lg text-sm font-bold transition">
                                Aktifkan
                            </button>
                        @endif
                    </form>
                @endif
            </div>
        </div>

    </div>
    @empty
        <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-gray-200 border-dashed">
            <i class="fas fa-users text-4xl text-gray-300 mb-3"></i>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Pengguna Tidak Ditemukan</h3>
            <p class="text-gray-500 text-sm">Coba gunakan kata kunci pencarian yang lain.</p>
        </div>
    @endforelse
</div>

{{-- PAGINATION --}}
<div class="mt-8">
    {{ $users->links() }}
</div>
@endsection