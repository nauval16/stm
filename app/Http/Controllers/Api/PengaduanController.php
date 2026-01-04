<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
     public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'required|string',
            'lokasi'     => 'required|string|max:255',
            'lampiran.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // ID palsu (simulasi)
        $pengaduanId = Str::uuid()->toString();

        $lampiran = [];

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('lampiran_pengaduan_dummy', 'public');
                $lampiran[] = $path;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil diterima (dummy)',
            'data' => [
                'pengaduan_id' => $pengaduanId,
                'judul'        => $request->judul,
                'deskripsi'    => $request->deskripsi,
                'lokasi'       => $request->lokasi,
                'status'       => 'Diproses',
                'lampiran'     => $lampiran
            ]
        ], 201);
    }
}
