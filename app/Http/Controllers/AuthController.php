<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function store(Request $request)
{
    // dd($request);
    $request->validate([
        'name'           => 'required|string|max:255',
        'nik'            => 'required|string|max:20|unique:users,nik',
        'jenis_kelamin'  => 'required|in:L,P',
        'notelp'         => 'required|string|max:20',
        'email'          => 'required|email|unique:users,email',
        'password'       => 'required|confirmed|min:6',
        'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // upload foto profil
    $fotoName = null;
    if ($request->hasFile('foto')) {
        $fotoName = time() . '.' . $request->foto->extension();
        $request->foto->move(public_path('uploads/profil'), $fotoName);
    }

    User::create([
        'name'           => $request->name,
        'nik'            => $request->nik,
        'jenis_kelamin'  => $request->jenis_kelamin,
        'notelp'         => $request->notelp,
        'email'          => $request->email,
        'password'       => Hash::make($request->password),
        'foto_profil'    => $fotoName,
        'level'          => 'user', // default level
    ]);

    return redirect()
        ->route('login')
        ->with('success', 'Registrasi berhasil, silakan login');
}

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // setara dengan password_verify + query user
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            $user = auth()->user();

            // redirect sesuai level (IDENTIK native)
            if ($user->level === 'admin') {
                return redirect('/admin/dashboard')
                    ->with('success', 'Login sebagai admin');
            }

            return redirect('/')
                ->with('success', 'Login berhasil');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
