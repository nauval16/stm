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
        $cctvAktif = Cctv::count(); 

        // Jalan Bermasalah = Pengaduan yang belum selesai (menunggu/diproses)
        $jalanRusak = Pengaduan::whereHas('statusTerakhir', function ($query) {
            $query->whereIn('status', ['menunggu', 'diproses']);
        })->count();

        // =====================
        // PENGADUAN TERBARU HARI INI
        // =====================
        // Gunakan with('user') agar bisa memanggil nama pelapor di view
        $pengaduanTerbaru = Pengaduan::with(['user', 'jalan'])
            ->whereDate('created_at', Carbon::today())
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
        // STATUS KONDISI JALAN (Berdasarkan Relasi Tabel kondisi_jalan)
        // =====================
        // Kita hitung berdasarkan nama 'kondisi' di database agar aman walau ID berubah
        $jalanLancar = Jalan::whereHas('kondisi', function($query) {
            $query->where('kondisi', 'Lancar');
        })->count();

        $jalanMacet = Jalan::whereHas('kondisi', function($query) {
            $query->where('kondisi', 'Macet');
        })->count();

        $jalanBanjir = Jalan::whereHas('kondisi', function($query) {
            $query->where('kondisi', 'Banjir');
        })->count();

        $jalanDitutup = Jalan::whereHas('kondisi', function($query) {
            $query->where('kondisi', 'Penutupan Jalan');
        })->count();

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
            'data',
            'jalanLancar',
            'jalanMacet',
            'jalanBanjir',
            'jalanDitutup'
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