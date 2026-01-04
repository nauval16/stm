<header class="w-full bg-white border-b border-gray-200 px-6 py-3 hidden sm:flex items-center justify-between">

    {{-- LEFT : Title + Breadcrumb --}}
    <div>
        <h1 class="text-xl font-bold text-blue-700 flex items-center gap-2">
            <i class="fas fa-traffic-light"></i>
            Smart Traffic Management
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Dashboard Admin / {{ ucfirst(request()->segment(2) ?? 'Dashboard') }}
        </p>
    </div>

    {{-- RIGHT : Time + User --}}
    <div x-data="{ isOpen: false, time: '' }"
         x-init="setInterval(() => time = new Date().toLocaleTimeString('id-ID'), 1000)"
         class="relative flex items-center gap-6">

        {{-- Clock --}}
        <div class="text-right">
            <p class="text-xs text-gray-500">Waktu Sistem</p>
            <p class="text-sm font-semibold text-gray-700" x-text="time"></p>
        </div>

        {{-- User Info --}}
        <div class="flex items-center gap-3">
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-800">
                    {{ auth()->user()->name }}
                </p>
                <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700">
                    Admin
                </span>
            </div>

            {{-- Avatar --}}
            <button @click="isOpen = !isOpen"
                class="relative w-11 h-11 rounded-full overflow-hidden border-2 border-blue-500 hover:ring-2 hover:ring-blue-300 transition">
                <img src="{{ auth()->user()->foto_profil 
                    ? asset('uploads/profil/' . auth()->user()->foto_profil)
                    : asset('img/default-avatar.png') }}"
                    class="w-full h-full object-cover">
            </button>
        </div>

        {{-- Overlay --}}
        <button x-show="isOpen"
            @click="isOpen = false"
            class="fixed inset-0 z-40 cursor-default"></button>

        {{-- Dropdown --}}
        <div x-show="isOpen"
             x-transition
             class="absolute right-0 top-14 w-44 bg-white rounded-xl shadow-lg border z-50">

            <a href="/admin/profile"
               class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-blue-50">
                <i class="fas fa-user text-blue-600"></i> Akun Saya
            </a>

            <hr>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

    </div>
</header>
