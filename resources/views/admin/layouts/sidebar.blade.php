<aside class="relative bg-sidebar h-screen w-64 hidden sm:block shadow-xl">
    <div class="p-6">
        <a href="{{ route('admin.dashboard') }}"
           class="text-white text-3xl font-semibold uppercase hover:text-gray-300">
            Admin
        </a>
    </div>

    <nav class="text-white text-base font-semibold pt-3">
        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center py-4 pl-6 nav-item {{ request()->routeIs('admin.dashboard') ? 'active-nav-link' : 'opacity-75' }}">
            <i class="fas fa-tachometer-alt mr-3"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
           class="flex items-center py-4 pl-6 nav-item {{ request()->is('admin/users*') ? 'active-nav-link' : 'opacity-75' }}">
            <i class="fas fa-users mr-3"></i>
            Data User
        </a>

        <a href="{{ route('admin.pengaduan.index') }}"
           class="flex items-center py-4 pl-6 nav-item {{ request()->is('admin/pengaduan*') ? 'active-nav-link' : 'opacity-75' }}">
            <i class="fas fa-clipboard-list mr-3"></i>
            Data Pengaduan
        </a>

        <a href="{{ route('admin.jalan.index') }}"
           class="flex items-center py-4 pl-6 nav-item {{ request()->is('admin/jalan*') ? 'active-nav-link' : 'opacity-75' }}">
            <i class="fas fa-road mr-3"></i>
            Data Jalan
        </a>

        <a href="{{ route('admin.cctv.index') }}"
           class="flex items-center py-4 pl-6 nav-item {{ request()->is('admin/cctv*') ? 'active-nav-link' : 'opacity-75' }}">
            <i class="fas fa-video mr-3"></i>
            Data CCTV
        </a>
    </nav>
</aside>
