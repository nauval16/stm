<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Pengaduan;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil 3 ulasan terbaru
        $ulasan = Ulasan::with('user')
            ->latest()
            ->limit(3)
            ->get();

        // 2. Ambil 3 pengaduan selesai beserta SEMUA relasinya (Eager Loading)
        $pengaduan_selesai = Pengaduan::with(['jalan', 'lampiran', 'status' => function($query) {
                // Urutkan status agar yang terbaru (selesai) ada di atas
                $query->latest();
            }])
            ->whereHas('status', function($query) {
                $query->where('status', 'selesai');
            })
            ->latest('updated_at') // Urutkan berdasarkan yang paling baru diupdate
            ->take(3)
            ->get();

        // Catatan: Pastikan nama view kamu di bawah ini benar. 
        // Jika nama filenya beranda.blade.php, ganti 'home' menjadi 'beranda'
        return view('home', compact('ulasan', 'pengaduan_selesai'));
    }
}