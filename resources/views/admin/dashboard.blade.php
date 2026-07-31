@extends('admin.layouts.main')

@section('title', 'Dashboard Admin')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Dashboard STM</h1>
        <p class="text-gray-500 mt-1">Pusat kendali lalu lintas & pengaduan masyarakat Kabupaten Bandung.</p>
    </div>
    <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-xl text-sm font-bold border border-blue-100 flex items-center gap-2">
        <i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- ================= KPI CARDS ================= --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Total Pengaduan -->
    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5 relative overflow-hidden group hover:border-blue-300 transition">
        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl z-10">
            <i class="fas fa-folder-open"></i>
        </div>
        <div class="z-10">
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Pengaduan</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-0.5">{{ $totalPengaduan }}</h2>
        </div>
        <div class="absolute -right-6 -top-6 text-blue-50 opacity-50 transform rotate-12 group-hover:scale-110 transition duration-500">
            <i class="fas fa-folder-open text-9xl"></i>
        </div>
    </div>

    <!-- Pengaduan Hari Ini -->
    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5 relative overflow-hidden group hover:border-emerald-300 transition">
        <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl z-10">
            <i class="fas fa-bell"></i>
        </div>
        <div class="z-10">
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Masuk Hari Ini</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-0.5">{{ $pengaduanHariIni }}</h2>
        </div>
        <div class="absolute -right-4 -top-4 text-emerald-50 opacity-50 transform rotate-12 group-hover:scale-110 transition duration-500">
        </div>
    </div>

    <!-- Jalan Bermasalah (Aktif) -->
    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5 relative overflow-hidden group hover:border-amber-300 transition">
        <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl z-10">
            <i class="fas fa-tools"></i>
        </div>
        <div class="z-10">
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Sedang Ditangani</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-0.5">{{ $jalanRusak }}</h2>
        </div>
        <div class="absolute -right-4 -top-4 text-amber-50 opacity-50 transform rotate-12 group-hover:scale-110 transition duration-500">
        </div>
    </div>

    <!-- CCTV Aktif -->
    <div class="bg-white border border-gray-200 p-6 rounded-2xl shadow-sm flex items-center gap-5 relative overflow-hidden group hover:border-purple-300 transition">
        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-2xl z-10">
            <i class="fas fa-video"></i>
        </div>
        <div class="z-10">
            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">CCTV Aktif</p>
            <h2 class="text-3xl font-extrabold text-gray-900 mt-0.5">{{ $cctvAktif }}</h2>
        </div>
        <div class="absolute -right-4 -top-4 text-purple-50 opacity-50 transform rotate-12 group-hover:scale-110 transition duration-500">
            <i class="fas fa-video text-9xl"></i>
        </div>
    </div>

</div>

{{-- ================= CHART + ACTIVITY ================= --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

    {{-- CHART --}}
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Tren Pengaduan Warga</h3>
            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-lg text-xs font-bold">7 Hari Terakhir</span>
        </div>
        <div class="relative h-64">
            <canvas id="chartPengaduan"></canvas>
        </div>
    </div>

    {{-- ACTIVITY --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 flex flex-col">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Aktivitas Hari Ini</h3>
            <a href="{{ route('admin.pengaduan.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-bold">Lihat Semua</a>
        </div>

        <div class="space-y-5 overflow-y-auto pr-2 flex-1">
            @forelse ($pengaduanTerbaru as $p)
                <div class="flex gap-4 items-start group">
                    <div class="w-2 h-2 mt-2 rounded-full bg-blue-500 group-hover:scale-150 transition-transform"></div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm line-clamp-1">{{ $p->judul }}</p>
                        <p class="text-xs text-gray-500 mt-0.5"><i class="fas fa-map-marker-alt text-red-400 mr-1"></i> {{ $p->jalan->nama_jalan ?? 'Lokasi tidak diketahui' }}</p>
                        <div class="flex items-center gap-2 mt-1.5">
                            <span class="text-[10px] font-bold bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $p->user->name ?? 'Warga' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $p->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 flex flex-col items-center">
                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center text-2xl mb-3">
                        <i class="fas fa-mug-hot"></i>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Belum ada laporan hari ini.<br>Waktunya bersantai sejenak!</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- ================= STATUS JALAN ================= --}}
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
    <h3 class="text-lg font-bold text-gray-900 mb-6">Monitoring Kondisi Jalan Real-time</h3>

    {{-- Kita ubah menjadi 4 kolom (lg:grid-cols-4) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Lancar (Hijau) -->
        <div class="p-5 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center justify-between hover:shadow-md transition duration-300 group">
            <div>
                <p class="text-emerald-700 font-bold uppercase tracking-wider text-[10px] mb-1">Lancar</p>
                <p class="text-3xl font-extrabold text-emerald-900">{{ $jalanLancar }}</p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                <i class="fas fa-road"></i>
            </div>
        </div>

        <!-- Macet (Merah) -->
        <div class="p-5 bg-red-50 border border-red-100 rounded-2xl flex items-center justify-between hover:shadow-md transition duration-300 group">
            <div>
                <p class="text-red-700 font-bold uppercase tracking-wider text-[10px] mb-1">Macet</p>
                <p class="text-3xl font-extrabold text-red-900">{{ $jalanMacet }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                <i class="fas fa-car-side"></i>
            </div>
        </div>

        <!-- Banjir (Biru) -->
        <div class="p-5 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-between hover:shadow-md transition duration-300 group">
            <div>
                <p class="text-blue-700 font-bold uppercase tracking-wider text-[10px] mb-1">Banjir</p>
                <p class="text-3xl font-extrabold text-blue-900">{{ $jalanBanjir }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                <i class="fas fa-water"></i>
            </div>
        </div>

        <!-- Penutupan Jalan (Abu-abu / Hitam) -->
        <div class="p-5 bg-gray-50 border border-gray-200 rounded-2xl flex items-center justify-between hover:shadow-md transition duration-300 group">
            <div>
                <p class="text-gray-700 font-bold uppercase tracking-wider text-[10px] mb-1">Ditutup</p>
                <p class="text-3xl font-extrabold text-gray-900">{{ $jalanDitutup }}</p>
            </div>
            <div class="w-12 h-12 bg-gray-200 text-gray-700 rounded-full flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                <i class="fas fa-traffic-light"></i>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('chartPengaduan');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Jumlah Pengaduan Masuk',
                data: {!! json_encode($data) !!},
                borderColor: '#2563eb', // blue-600
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4, // Membuat garis melengkung halus (smooth curve)
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 10,
                    cornerRadius: 8,
                    displayColors: false,
                }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { borderDash: [4, 4], color: '#e5e7eb' },
                    ticks: { stepSize: 1, color: '#6b7280' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#6b7280' }
                }
            }
        }
    });
</script>
@endpush