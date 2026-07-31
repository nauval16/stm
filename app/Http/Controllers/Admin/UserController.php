<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        // withCount('pengaduan') akan otomatis menghitung relasi pengaduan tiap user
        $users = User::withCount('pengaduan')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
            })
            ->latest()
            ->paginate(12);

        // Perhitungan Statistik yang Benar
        $totalUser = User::count();
        $userAktif = User::where('is_active', true)->count();
        $userNonAktif = User::where('is_active', false)->count();

        return view('admin.users', compact(
            'users',
            'totalUser',
            'userAktif',
            'userNonAktif'
        ));
    }

    // Fungsi baru untuk Tombol Aktif/Nonaktif
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Cek agar admin tidak bisa menonaktifkan dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri!');
        }

        // Balikkan status (Jika true jadi false, jika false jadi true)
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "User {$user->name} berhasil {$status}!");
    }
}