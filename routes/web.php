<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthPasswordController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PanitiaController;
use App\Http\Controllers\PanitiaEventController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. HALAMAN UTAMA & PUBLIK
// ==========================================
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/jelajahi', [EventController::class, 'index'])->name('jelajahi');
Route::get('/event/{id}', [EventController::class, 'show'])->name('event.show');
Route::get('/tentang', function () { return view('tentang'); })->name('tentang');
Route::get('/hubungi', function () { return view('hubungi'); })->name('hubungi');

// ==========================================
// 2. AUTENTIKASI (LOGIN, REGISTER & LUPA PASSWORD)
// ==========================================
Route::get('/pilih-role', function () {
    return view('auth.pilih-role');
})->name('pilih.role');

Route::get('/pilih-role-daftar', [AuthController::class, 'showRegisterRole'])->name('pilih.role.daftar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Halaman Lupa Password & Ubah Password Mandiri
    Route::get('/lupa-password', [AuthPasswordController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-password', [AuthPasswordController::class, 'updatePasswordDirect'])->name('password.update.manual');

    // Opsional jika masih ingin pakai alur link/token reset password
    Route::post('/kirim-link-reset', [AuthPasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthPasswordController::class, 'resetPassword'])->name('password.store');
});

// Google OAuth
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Logout (mendukung GET & POST agar aman dari 419 / 405 dan langsung balik ke beranda)
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 3. FITUR PESERTA
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/peserta/daftar/{id}', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/peserta/daftar/{id}', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/peserta/pendaftaran', [PendaftaranController::class, 'riwayat'])->name('pendaftaran.riwayat');

    Route::get('/event/{id_event}/daftar', [PendaftaranController::class, 'showForm'])->name('pendaftaran.form');
    Route::post('/event/{id_event}/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store.event');
    Route::get('/riwayat-pendaftaran', [PendaftaranController::class, 'riwayat'])->name('pendaftaran.riwayat.alt');
});

// ==========================================
// 4. FITUR VERIFIKASI (PANITIA & ADMIN)
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::get('/kelola/pendaftaran', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::patch('/kelola/pendaftaran/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
});

// ==========================================
// 5. RUTE KHUSUS ADMIN PUSAT (VERIFIKASI EVENT)
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/verifikasi-event', [AdminController::class, 'daftarPending'])->name('admin.event.pending');
    Route::post('/admin/event/{id}/setujui', [AdminController::class, 'verifikasiEvent'])->name('admin.event.setujui');
    Route::post('/admin/event/{id}/tolak', [AdminController::class, 'tolakEvent'])->name('admin.event.tolak');
});

// ==========================================
// 6. KELOLA EVENT OLEH PANITIA & ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin,panitia'])->group(function () {
    Route::get('/panitia/event/create', [EventController::class, 'create'])->name('panitia.event.create');
    Route::post('/panitia/event', [EventController::class, 'store'])->name('panitia.event.store');
});

// ==========================================
// 7. RUTE KHUSUS PANITIA
// ==========================================
Route::middleware(['auth', 'role:panitia'])->group(function () {
    Route::get('/panitia/dashboard', [PanitiaController::class, 'dashboard'])->name('panitia.dashboard');
    Route::put('/panitia/profil', [PanitiaController::class, 'updateProfil'])->name('panitia.profil.update');

    Route::get('/panitia/event/buat', [PanitiaEventController::class, 'create'])->name('panitia.event.buat');
    Route::post('/panitia/event/simpan', [PanitiaEventController::class, 'store'])->name('panitia.event.simpan');

    Route::get('/panitia/event/{id}/edit', [PanitiaEventController::class, 'editEvent'])->name('panitia.event.edit');
    Route::put('/panitia/event/{id}', [PanitiaEventController::class, 'updateEvent'])->name('panitia.event.update');
});

// ==========================================
// 8. RUTE KHUSUS PESERTA
// ==========================================
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/peserta/dashboard', [PesertaController::class, 'dashboard'])->name('peserta.dashboard');
    Route::put('/peserta/profil', [PesertaController::class, 'updateProfil'])->name('peserta.profil.update');
});