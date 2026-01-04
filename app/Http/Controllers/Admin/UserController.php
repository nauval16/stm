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

        $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
            })
            ->latest()
            ->paginate(12);

        $totalUser = User::count();
        $userAktif = User::count();
        $userNonAktif = User::count();

        return view('admin.users', compact(
            'users',
            'totalUser',
            'userAktif',
            'userNonAktif'
        ));
    }
}
