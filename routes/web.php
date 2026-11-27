<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;

// Beranda: semua orang melihat landing page (tamu maupun yang sudah login)
Route::get('/', fn () => view('landing'))->name('landing');

// ---- Tamu (belum login) ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

// ---- Sudah login ----
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pengarah setelah login: admin ke dashboard, relawan ke beranda (KF-02)
    Route::get('/home', function () {
        return redirect(auth()->user()->role === 'admin' ? '/admin/dashboard' : '/');
    })->name('home');
});

// ---- Khusus admin (KF-04, KF-05 sampai KF-08) ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('kegiatan', AdminKegiatanController::class)
        ->except('show')
        ->parameters(['kegiatan' => 'id'])
        ->names('admin.kegiatan');
});

// ---- Khusus relawan (KF-04) ----
Route::middleware(['auth', 'role:relawan'])->group(function () {
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index'); // KF-13
});
