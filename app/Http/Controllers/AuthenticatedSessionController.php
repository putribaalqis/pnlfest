<?php

use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

// 1. Halaman Pilih Role (Muncul saat tombol "Masuk" diklik)
Route::get('/pilih-role', function () {
    return view('auth.pilih-role');
})->name('pilih.role');

// 2. Halaman Form Login (Menampilkan view login.blade.php kita)
Route::get('/login', function (Request $request) {
    return view('auth.login');
})->name('login');

// 3. Proses pengiriman form login (Arahkan ke controller kamu, misal AuthController atau biarkan sesuai projectmu)
// Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);