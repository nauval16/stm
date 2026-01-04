@extends('admin.layouts.main')

@section('title', 'Manajemen User')

@section('content')
<h1 class="text-3xl font-bold text-gray-800 mb-6">Manajemen User</h1>

{{-- STATISTIC --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">Total User</p>
        <h2 class="text-4xl font-bold">{{ $totalUser }}</h2>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">User Aktif</p>
        <h2 class="text-4xl font-bold">10</h2>
    </div>

    <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm">User Nonaktif</p>
        <h2 class="text-4xl font-bold">{{ $userNonAktif }}</h2>
    </div>
</div>

{{-- SEARCH --}}
<form method="GET" class="mb-8">
    <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Cari nama atau email user..."
        class="w-full md:w-1/2 border rounded-lg px-4 py-2 focus:ring focus:ring-blue-300">
</form>

{{-- USER CARD --}}
<div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse ($users as $u)
    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition overflow-hidden">
        <div class="bg-blue-100 p-4 flex items-center gap-3">
            <div class="h-12 w-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-xl">
                {{ strtoupper(substr($u->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-semibold text-gray-800">{{ $u->name }}</p>
                <p class="text-sm text-gray-500">{{ $u->email }}</p>
            </div>
        </div>

        <div class="p-4 space-y-3">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Role</span>
                <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 font-medium">
                    {{ $u->role ?? 'User' }}
                </span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Status</span>
                    <span class="text-green-600 font-semibold">Aktif</span>
            </div>

            <div class="text-xs text-gray-400">
                Bergabung {{ $u->created_at->diffForHumans() }}
            </div>
        </div>

        <div class="bg-gray-50 p-4 flex justify-between">
            <a href="#" class="text-blue-600 hover:underline text-sm font-medium">
                Detail
            </a>
            <a href="#" class="text-red-600 hover:underline text-sm font-medium">
                Nonaktifkan
            </a>
        </div>
    </div>
    @empty
        <p class="text-gray-500">User tidak ditemukan</p>
    @endforelse
</div>

{{-- PAGINATION --}}
<div class="mt-10">
    {{ $users->links() }}
</div>
@endsection
