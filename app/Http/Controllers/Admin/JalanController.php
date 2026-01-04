<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jalan;
use App\Models\KondisiJalan;
use Illuminate\Http\Request;

class JalanController extends Controller
{
    public function index()
    {
        $jalan = Jalan::with('kondisi')->latest()->get();
        return view('admin.jalan.index', compact('jalan'));
    }

    public function create()
    {
        $kondisi = KondisiJalan::all();
        return view('admin.jalan.create', compact('kondisi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jalan' => 'required|string|max:150',
            'kecamatan'  => 'required|string|max:100',
            'kondisi_id' => 'required|exists:kondisi_jalan,id',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
        ]);

        Jalan::create([
            'nama_jalan' => $request->nama_jalan,
            'kecamatan'  => $request->kecamatan,
            'kondisi_id' => $request->kondisi_id,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
        ]);

        return redirect()
            ->route('admin.jalan.index')
            ->with('success', 'Data jalan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jalan   = Jalan::findOrFail($id);
        $kondisi = KondisiJalan::all();

        return view('admin.jalan.edit', compact('jalan', 'kondisi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jalan' => 'required|string|max:150',
            'kecamatan'  => 'required|string|max:100',
            'kondisi_id' => 'required',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
        ]);

        $jalan = Jalan::findOrFail($id);
        $jalan->update($request->all());

        return redirect()
            ->route('admin.jalan.index')
            ->with('success', 'Data jalan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Jalan::findOrFail($id)->delete();

        return redirect()
            ->route('admin.jalan.index')
            ->with('success', 'Data jalan berhasil dihapus');
    }
}
