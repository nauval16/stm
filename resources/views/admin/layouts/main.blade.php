<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Smart Traffic')</title>

    {{-- Tailwind --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">

    <link rel="icon" type="image/png" href="{{ asset('img/logo1.png') }}">

    {{-- Font --}}
    <style>
        @import url('https://fonts.googleapis.com/css?family=Karla:400,700&display=swap');

        .font-family-karla {
            font-family: karla;
        }
        .bg-sidebar { background: #3d68ff; }
        .nav-item:hover { background: #1947ee; }
        .active-nav-link { background: #1947ee; }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-100 font-family-karla flex">

    {{-- SIDEBAR --}}
    @include('admin.layouts.sidebar')

    <div class="w-full flex flex-col h-screen overflow-y-hidden">

        {{-- HEADER --}}
        @include('admin.layouts.header')

        {{-- MOBILE NAV --}}
        @include('admin.layouts.mobile-nav')

        {{-- CONTENT --}}
        <div class="w-full overflow-x-hidden border-t flex flex-col">
            <main class="w-full flex-grow p-6">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            @include('admin.layouts.footer')
        </div>

    </div>

    {{-- Alpine --}}
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>

    {{-- FontAwesome --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/js/all.min.js"></script>

    {{-- ChartJS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>

    @stack('scripts')
</body>
</html>
