<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Beranda publik: isi dengan materi dari desain web Anda.
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Registrasi dan login: hanya untuk tamu (belum login).
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Logout memakai POST dan hanya untuk pengguna yang sudah login.
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Halaman pelanggan: cukup login (admin juga boleh membukanya).
Route::get('/akun', function () {
    return view('akun.index');
})->middleware('auth')->name('akun');

// Halaman admin: harus login DAN berperan admin. Route admin berikutnya
// (CRUD master, proses transaksi, laporan) ditambahkan di dalam kelompok ini.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});
