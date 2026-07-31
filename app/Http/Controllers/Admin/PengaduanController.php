<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\StatusPengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function index()
    {
        $menunggu = Pengaduan::with(['user', 'jalan', 'statusTerakhir', 'lampiran'])
            ->whereHas('statusTerakhir', function ($q) {
                $q->where('status', 'menunggu');
            })
            ->latest()
            ->get();

        $diproses = Pengaduan::with(['user', 'jalan', 'statusTerakhir', 'lampiran'])
            ->whereHas('statusTerakhir', function ($q) {
                $q->where('status', 'diproses');
            })
            ->latest()
            ->get();

        $selesai = Pengaduan::with(['user', 'jalan', 'statusTerakhir', 'lampiran'])
            ->whereHas('statusTerakhir', function ($q) {
                $q->where('status', 'selesai');
            })
            ->latest()
            ->get();

        return view('admin.pengaduan.index', compact(
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::with([
            'user',
            'jalan',
            'lampiran',
            'status' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * UPDATE STATUS OLEH ADMIN (TERMASUK FOTO BUKTI SELESAI)
     */
    public function updateStatus(Request $request, $id)
    {
        // 1. Validasi input
        $request->validate([
            'status'     => 'required|in:menunggu,diproses,selesai,ditolak',
            'deskripsi'  => 'nullable|string', // Deskripsi dari textarea
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:5120' // Maksimal 5MB
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        // 2. Tentukan Deskripsi (Gunakan manual jika diisi, jika kosong pakai auto)
        $deskripsiTeks = $request->deskripsi ? $request->deskripsi : $this->getDeskripsiStatus($request->status);

        // 3. Tangani Upload Foto Bukti (Khusus jika status selesai)
        $fotoPath = null;
        if ($request->status === 'selesai' && $request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('bukti_pengaduan', 'public');
        }

        // 4. Simpan ke database
        StatusPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'status'       => $request->status,
            'deskripsi'    => $deskripsiTeks,
            'foto_bukti'   => $fotoPath
        ]);

        // Opsional: Touch tabel utama agar updated_at nya ikut terbarui
        $pengaduan->touch();

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui!');
    }

    /**
     * Deskripsi otomatis tiap status
     */
    private function getDeskripsiStatus($status)
    {
        return match ($status) {
            'menunggu'  => 'Pengaduan menunggu verifikasi admin',
            'diproses'  => 'Pengaduan sedang diproses oleh petugas',
            'selesai'   => 'Pengaduan telah selesai ditangani',
            'ditolak'   => 'Pengaduan ditolak karena tidak valid',
            default     => null,
        };
    }
}