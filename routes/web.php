<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CctvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\RuteController;
use App\Http\Controllers\User\DashboardController;

// ADMIN CONTROLLER
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\JalanController as AdminJalanController;
use App\Http\Controllers\Admin\CctvController as AdminCctvController;

// LOGIN DAN REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('showRegister');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
Route::get('/cctv', [CctvController::class, 'index'])->name('cctv.index');
Route::get('/rute', [RuteController::class, 'index'])->name('rute');

// USER INGIN KIRIM PENGADUAN DAN ULASAN HARUS LOGIN
Route::middleware(['auth', 'user'])->group(function () {
        Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');

        Route::get('/ulasan', [UlasanController::class, 'index'])->name('ulasan.index');
        Route::post('/ulasan', [UlasanController::class, 'store'])->name('ulasan.store');
});

Route::middleware(['auth', 'admin'])->group(function () {
        // DASHBOARD
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Profil
        Route::get('/admin/profile', [AdminDashboardController::class, 'profile'])->name('admin.profile');


        // DATA USER
        Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::post('/users/{id}/toggle', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle');

        // DATA PENGADUAN
        Route::get('/admin/pengaduan', [AdminPengaduanController::class, 'index'])->name('admin.pengaduan.index');
        Route::post('/admin/pengaduan/{id}/status', [AdminPengaduanController::class, 'updateStatus'])->name('admin.pengaduan.status');
        Route::get('/pengaduan/{id}', [AdminPengaduanController::class, 'show'])->name('admin.pengaduan.show');

        // CRUD JALAN
        Route::get('/admin/jalan', [AdminJalanController::class, 'index'])->name('admin.jalan.index');
        Route::get('/admin/jalan/create', [AdminJalanController::class, 'create'])->name('admin.jalan.create');
        Route::post('/admin/jalan', [AdminJalanController::class, 'store'])->name('admin.jalan.store');
        Route::get('/admin/jalan/{id}/edit', [AdminJalanController::class, 'edit'])->name('admin.jalan.edit');
        Route::put('/admin/jalan/{id}', [AdminJalanController::class, 'update'])->name('admin.jalan.update');
        Route::delete('/admin/jalan/{id}', [AdminJalanController::class, 'destroy'])->name('admin.jalan.destroy');

        // CRUD CCTV
        Route::get('/admin/cctv', [AdminCctvController::class, 'index'])->name('admin.cctv.index');
        Route::get('/admin/cctv/create', [AdminCctvController::class, 'create'])->name('admin.cctv.create');
        Route::post('/admin/cctv', [AdminCctvController::class, 'store'])->name('admin.cctv.store');
        Route::get('/admin/cctv/{id}/edit', [AdminCctvController::class, 'edit'])->name('admin.cctv.edit');
        Route::put('/admin/cctv/{id}', [AdminCctvController::class, 'update'])->name('admin.cctv.update');
        Route::delete('/admin/cctv/{id}', [AdminCctvController::class, 'destroy'])->name('admin.cctv.destroy');
});


