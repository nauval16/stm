<header x-data="{ isOpen: false }" class="w-full bg-sidebar py-5 px-6 sm:hidden">
    <div class="flex items-center justify-between">
        <span class="text-white text-3xl font-semibold uppercase">Admin</span>
        <button @click="isOpen = !isOpen" class="text-white text-3xl">
            <i x-show="!isOpen" class="fas fa-bars"></i>
            <i x-show="isOpen" class="fas fa-times"></i>
        </button>
    </div>

    <nav x-show="isOpen" class="flex flex-col pt-4 text-white font-semibold">
        <a href="{{ route('admin.dashboard') }}" class="py-2 pl-4 nav-item">Dashboard</a>
        <a href="{{ route('admin.users.index') }}" class="py-2 pl-4 nav-item">Data User</a>
        <a href="{{ route('admin.pengaduan.index') }}" class="py-2 pl-4 nav-item">Pengaduan</a>
        <a href="{{ route('admin.jalan.index') }}" class="py-2 pl-4 nav-item">Data Jalan</a>
        <a href="{{ route('admin.cctv.index') }}" class="py-2 pl-4 nav-item">Data CCTV</a>
    </nav>
</header>
