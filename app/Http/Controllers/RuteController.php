<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jalan;
use App\Models\Pengaduan;

class RuteController extends Controller
{
    public function index()
    {
        // Ambil semua jalan
        $jalan = Jalan::with('kondisi')->get();

        // Ambil titik rawan banjir / macet dari pengaduan
        $titikRawan = Pengaduan::whereHas('jalan', function($q){
            $q->whereNotNull('id');
        })->with('jalan')->get()->map(function($p){
            return [
                'nama' => $p->jalan->nama_jalan,
                'tipe' => $p->judul, // misal 'banjir' atau 'macet'
                'koordinat' => [
                    $p->jalan->kordinat->latitude ?? -6.9848,
                    $p->jalan->kordinat->longitude ?? 107.5895
                ]
            ];
        });

        return view('rute', compact('titikRawan'));
    }
}
