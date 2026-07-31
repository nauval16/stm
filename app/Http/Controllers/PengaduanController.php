<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\LampiranPengaduan;
use App\Models\StatusPengaduan;
use App\Models\Jalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    /**
     * Halaman pengaduan user
     */
    public function index()
    {
        return view('pengaduan', [
            'jalan' => Jalan::orderBy('nama_jalan')->get(),
            'pengaduan' => Pengaduan::with(['jalan', 'lampiran', 'status'])
                ->where('user_id', Auth::id())
                ->orderByDesc('id')
                ->get()
        ]);
    }

    /**
     * Simpan pengaduan baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'deskripsi'  => 'required|string',
            'jalan_id'   => 'required|exists:jalan,id',
            'lokasi'     => 'required|string|max:255',
            'lampiran.*' => 'nullable|image|mimes:jpg,jpeg,png|max:5120' // jadi 5MB
        ]);

        // Simpan pengaduan
        $pengaduan = Pengaduan::create([
            'user_id'   => Auth::id(),
            'jalan_id'  => $request->jalan_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi'    => $request->lokasi
        ]);

        // Simpan status awal
        StatusPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'status'  => 'menunggu'
        ]);

        // Simpan lampiran (jika ada)
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('lampiran_pengaduan', 'public');

                LampiranPengaduan::create([
                    'pengaduan_id' => $pengaduan->id,
                    'file_path'    => $path
                ]);
            }
        }

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim');
    }
}
