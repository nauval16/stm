<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UlasanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'rating'    => 'required|integer|min:1|max:5'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil diterima (dummy)',
            'data' => [
                'ulasan_id' => Str::uuid()->toString(),
                'deskripsi' => $request->deskripsi,
                'rating'    => $request->rating,
                'created_at'=> now()->toDateTimeString()
            ]
        ], 201);
    }
}
