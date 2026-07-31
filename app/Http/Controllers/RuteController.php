<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jalan;
use App\Models\Pengaduan;

class RuteController extends Controller
{
    public function index()
    {
        // Mengambil semua data jalan beserta relasi kondisi jalan
        $dataJalan = Jalan::with('kondisi')->get();

        return view('rute', compact('dataJalan'));
    }
}
