@php
    if (!isset($activePage)) $activePage = '';
@endphp

<nav class="bg-white border-b shadow-md sticky top-0 w-full z-50">
    <div class="max-w-screen-xl mx-auto flex items-center justify-between px-6 py-4">

        <!-- Logo & Judul -->
        <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
            <img src="{{ asset('img/logo1.png') }}" alt="Logo" class="h-10">
            <span class="text-2xl font-bold text-blue-800">
                Smart Traffic - Bandung
            </span>
        </a>

        <!-- Menu (Desktop) -->
        <ul class="hidden md:flex gap-8 text-gray-800 font-medium">
            <li>
                <a href="{{ url('/') }}"
                   class="{{ $activePage === 'beranda'
                       ? 'text-blue-700 font-semibold'
                       : 'hover:text-blue-700 transition' }}">
                    Beranda
                </a>
            </li>

            <li>
                <a href="{{ url('/layanan') }}"
                   class="{{ $activePage === 'layanan'
                       ? 'text-blue-700 font-semibold'
                       : 'hover:text-blue-700 transition' }}">
                    Layanan
                </a>
            </li>

            <li>
                <a href="{{ url('/cctv') }}"
                   class="{{ $activePage === 'cctv'
                       ? 'text-blue-700 font-semibold'
                       : 'hover:text-blue-700 transition' }}">
                    CCTV
                </a>
            </li>

            <li>
                <a href="{{ url('/pengaduan') }}"
                   class="{{ $activePage === 'pengaduan'
                       ? 'text-blue-700 font-semibold'
                       : 'hover:text-blue-700 transition' }}">
                    Pengaduan
                </a>
            </li>
        </ul>

        <!-- User / Auth (Desktop) -->
        <div class="hidden md:flex items-center gap-4">
            @auth
                <img
                    src="{{ asset('uploads/profil/'.auth()->user()->foto_profil) }}"
                    class="w-9 h-9 rounded-full border object-cover"
                    alt="Foto Profil">

                <span class="text-gray-800 font-medium text-sm">
                    {{ auth()->user()->nama }}
                </span>

                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button
                        class="bg-red-500 text-white px-3 py-1.5 rounded-md text-sm hover:bg-red-600">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ url('/login') }}"
                   class="px-4 py-2 text-sm border border-blue-700 rounded-lg
                          text-blue-700 hover:bg-blue-100">
                    Login
                </a>

                <a href="{{ url('/register') }}"
                   class="px-4 py-2 text-sm bg-blue-700 text-white rounded-lg
                          hover:bg-blue-800">
                    Register
                </a>
            @endauth
        </div>

        <!-- Hamburger (Mobile) -->
        <div class="md:hidden">
            <button id="menu-toggle" class="focus:outline-none">
                <svg class="w-6 h-6 text-blue-800" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Dropdown Menu (Mobile) -->
    <div id="menu"
         class="hidden md:hidden bg-white border-t shadow-md px-6 py-4 space-y-4">

        <a href="{{ url('/') }}"
           class="block {{ $activePage === 'beranda'
               ? 'text-blue-700 font-semibold'
               : 'hover:text-blue-700' }}">
            Beranda
        </a>

        <a href="{{ url('/layanan') }}"
           class="block {{ $activePage === 'layanan'
               ? 'text-blue-700 font-semibold'
               : 'hover:text-blue-700' }}">
            Layanan
        </a>

        <a href="{{ url('/cctv') }}"
           class="block {{ $activePage === 'cctv'
               ? 'text-blue-700 font-semibold'
               : 'hover:text-blue-700' }}">
            CCTV
        </a>

        <a href="{{ url('/pengaduan') }}"
           class="block {{ $activePage === 'pengaduan'
               ? 'text-blue-700 font-semibold'
               : 'hover:text-blue-700' }}">
            Pengaduan
        </a>

        <hr class="my-2">

        @auth
            <div class="flex items-center gap-3">
                <img
                    src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                    class="w-8 h-8 rounded-full object-cover border"
                    alt="Foto Profil">

                <span class="text-gray-800 text-sm">
                    {{ auth()->user()->nama }}
                </span>
            </div>

            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button
                    class="block w-full bg-red-500 text-white text-center
                           px-4 py-2 rounded-md mt-2 hover:bg-red-600">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ url('/login') }}"
               class="block px-4 py-2 text-sm border border-blue-700
                      rounded-lg text-blue-700 text-center hover:bg-blue-100">
                Login
            </a>

            <a href="{{ url('/register') }}"
               class="block px-4 py-2 text-sm bg-blue-700 text-white
                      rounded-lg text-center hover:bg-blue-800">
                Register
            </a>
        @endauth
    </div>
</nav>

<script>
    document.getElementById('menu-toggle')
        .addEventListener('click', function () {
            document.getElementById('menu')
                .classList.toggle('hidden');
        });
</script>
