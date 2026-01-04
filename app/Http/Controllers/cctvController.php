<?php

namespace App\Http\Controllers;

use App\Models\Cctv;

class CctvController extends Controller
{
    public function index()
    {
        // ambil CCTV + relasi jalan
        $cctvs = Cctv::with('jalan')->get();

        return view('cctv', compact('cctvs'));
    }
}
