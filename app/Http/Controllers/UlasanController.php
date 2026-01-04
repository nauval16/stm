<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        // Ambil 3 ulasan terbaru (sama seperti native)
        $ulasanTerbaru = Ulasan::with('user')
            ->latest()
            ->take(3)
            ->get();

        return view('ulasan', compact('ulasanTerbaru'));
    }

    public function store(Request $request)
{
    $request->validate([
        'deskripsi' => 'required|string',
        'rating'    => 'required|integer|min:1|max:5'
    ]);

    Ulasan::create([
        'user_id'   => auth()->id(),
        'deskripsi' => $request->deskripsi,
        'nilai'     => $request->rating, // 🔥 PENTING
    ]);

    return redirect()->back()->with('success', 'Ulasan berhasil dikirim');
}

}
