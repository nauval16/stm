<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cctv;
use App\Models\Jalan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CctvController extends Controller
{
    public function index()
    {
        $cctv = Cctv::with('jalan')->latest()->get();
        return view('admin.cctv.index', compact('cctv'));
    }

    public function create()
    {
        $jalan = Jalan::all();
        return view('admin.cctv.create', compact('jalan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jalan_id'   => 'required|exists:jalan,id',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'link_akses' => 'required|url',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('cctv', 'public');
        }

        Cctv::create($data);

        return redirect()
            ->route('admin.cctv.index')
            ->with('success', 'Data CCTV berhasil ditambahkan');
    }

    public function edit($id)
    {
        $cctv = Cctv::findOrFail($id);
        $jalan = Jalan::all();

        return view('admin.cctv.edit', compact('cctv', 'jalan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jalan_id'   => 'required|exists:jalan,id',
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'link_akses' => 'required|url',
        ]);

        $cctv = Cctv::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($cctv->gambar) {
                Storage::disk('public')->delete($cctv->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('cctv', 'public');
        }

        $cctv->update($data);

        return redirect()
            ->route('admin.cctv.index')
            ->with('success', 'Data CCTV berhasil diperbarui');
    }

    public function destroy($id)
    {
        $cctv = Cctv::findOrFail($id);

        if ($cctv->gambar) {
            Storage::disk('public')->delete($cctv->gambar);
        }

        $cctv->delete();

        return redirect()
            ->route('admin.cctv.index')
            ->with('success', 'Data CCTV berhasil dihapus');
    }
}
