@extends('admin.layouts.main')

@section('title', 'Dashboard Admin')

@section('content')

{{-- ================= HEADER ================= --}}
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Smart Traffic Management</h1>
    <p class="text-gray-600 mt-1">
        Pusat kendali lalu lintas & pengaduan masyarakat Kabupaten Bandung
    </p>
</div>

{{-- ================= KPI CARDS ================= --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white p-6 rounded-xl shadow">
        <p class="text-sm uppercase tracking-wide opacity-90">Total Pengaduan</p>
        <h2 class="text-4xl font-bold mt-2">{{ $totalPengaduan }}</h2>
        <p class="text-xs mt-2 opacity-80">Sejak sistem berjalan</p>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-700 text-white p-6 rounded-xl shadow">
        <p class="text-sm uppercase tracking-wide opacity-90">Pengaduan Hari Ini</p>
        <h2 class="text-4xl font-bold mt-2">{{ $pengaduanHariIni }}</h2>
        <p class="text-xs mt-2 opacity-80">Update real-time</p>
    </div>

    <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-white p-6 rounded-xl shadow">
        <p class="text-sm uppercase tracking-wide opacity-90">Jalan Bermasalah</p>
        <h2 class="text-4xl font-bold mt-2">{{ $jalanRusak }}</h2>
        <p class="text-xs mt-2 opacity-80">Butuh penanganan</p>
    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-700 text-white p-6 rounded-xl shadow">
        <p class="text-sm uppercase tracking-wide opacity-90">CCTV Aktif</p>
        <h2 class="text-4xl font-bold mt-2">{{ $cctvAktif }}</h2>
        <p class="text-xs mt-2 opacity-80">Monitoring lalu lintas</p>
    </div>

</div>

{{-- ================= CHART + ACTIVITY ================= --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">

    {{-- CHART --}}
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Tren Pengaduan Lalu Lintas (7 Hari Terakhir)
        </h3>
        <canvas id="chartPengaduan" height="120"></canvas>
    </div>

    {{-- ACTIVITY --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Pengaduan Masuk Hari Ini
        </h3>

        @forelse ($pengaduanTerbaru as $p)
            <div class="border-l-4 border-blue-500 pl-4 mb-4">
                <p class="font-semibold text-gray-800">
                    {{ $p->judul }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $p->lokasi }} • {{ $p->created_at->diffForHumans() }}
                </p>
            </div>
        @empty
            <p class="text-gray-500 text-sm text-center mt-6">
                Belum ada pengaduan hari ini
            </p>
        @endforelse
    </div>

</div>

{{-- ================= STATUS JALAN ================= --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">
        Status Kondisi Jalan
    </h3>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">

        <div class="p-6 bg-green-100 rounded-xl">
            <p class="text-green-700 font-semibold uppercase text-sm">Lancar</p>
            <p class="text-4xl font-bold text-green-800 mt-2">
                {{ $jalanLancar ?? 0 }}
            </p>
        </div>

        <div class="p-6 bg-yellow-100 rounded-xl">
            <p class="text-yellow-700 font-semibold uppercase text-sm">Padat</p>
            <p class="text-4xl font-bold text-yellow-800 mt-2">
                {{ $jalanPadat ?? 0 }}
            </p>
        </div>

        <div class="p-6 bg-red-100 rounded-xl">
            <p class="text-red-700 font-semibold uppercase text-sm">Macet</p>
            <p class="text-4xl font-bold text-red-800 mt-2">
                {{ $jalanMacet ?? 0 }}
            </p>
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
                label: 'Jumlah Pengaduan',
                data: {!! json_encode($data) !!},
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
