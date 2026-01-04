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

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,ditolak'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        StatusPengaduan::create([
            'pengaduan_id' => $pengaduan->id,
            'status'       => $request->status,
            'deskripsi'    => $this->getDeskripsiStatus($request->status)
        ]);

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui');
    }

    /**
     * Deskripsi otomatis tiap status (opsional tapi KEREN)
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
}
