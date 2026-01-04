<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with('user')
            ->latest()
            ->limit(3)
            ->get();

        return view('home', compact('ulasan'));
    }
}
