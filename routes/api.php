<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PengaduanController as ApiPengaduanController;
use App\Http\Controllers\Api\UlasanController as ApiUlasanController;


Route::post('/pengaduan', [ApiPengaduanController::class, 'store']);
Route::post('/ulasan', [ApiUlasanController::class, 'store']);
