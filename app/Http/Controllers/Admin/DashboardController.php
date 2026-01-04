<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Jalan;
use App\Models\Cctv;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // =====================
        // STATISTIK UTAMA
        // =====================
        $totalPengaduan = Pengaduan::count();

        $pengaduanHariIni = Pengaduan::whereDate('created_at', Carbon::today())->count();

        $jalanRusak = Jalan::count(); // sementara semua jalan

        $cctvAktif = Cctv::count(); // Sementara

        // =====================
        // PENGADUAN TERBARU HARI INI
        // =====================
        $pengaduanTerbaru = Pengaduan::whereDate('created_at', Carbon::today())
            ->latest()
            ->take(5)
            ->get();

        // =====================
        // DATA CHART (7 HARI TERAKHIR)
        // =====================
        $chartData = Pengaduan::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $labels = $chartData->pluck('tanggal')->map(function ($tgl) {
            return Carbon::parse($tgl)->format('d M');
        });

        $data = $chartData->pluck('total');

        // =====================
        // KIRIM KE VIEW
        // =====================
        return view('admin.dashboard', compact(
            'totalPengaduan',
            'pengaduanHariIni',
            'jalanRusak',
            'cctvAktif',
            'pengaduanTerbaru',
            'labels',
            'data'
        ));
    }

    public function profile()
    {
        return view('admin.profile', [
            'totalPengaduan' => \App\Models\Pengaduan::count(),
            'totalJalan' => \App\Models\Jalan::count(),
            'totalCctv' => \App\Models\Cctv::count(),
        ]);
    }
}
