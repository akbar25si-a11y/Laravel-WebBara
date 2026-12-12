<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UkuranPelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\AuthController;

Route::get('/matakuliah', [MatakuliahController::class, 'index']);
Route::get('/matakuliah/show/{kode?}', [MatakuliahController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'home'])->name('home.guest');

/*
|--------------------------------------------------------------------------
| Authentication (hanya untuk yang BELUM login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/auth', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/auth', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

// Link reset password dari email
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Login With Google
Route::middleware('guest')->group(function () {
    Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
    Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

/*
|--------------------------------------------------------------------------
| Harus login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---- Role: Admin saja ----
    Route::middleware('checkrole:Admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('dashboard');

        Route::resource('pelanggan', PelangganController::class);
        Route::resource('ukuran', UkuranPelangganController::class);
        Route::resource('pesanan', PesananController::class);
        Route::resource('user', UserController::class);
        Route::resource('layanan', LayananController::class);
        Route::resource('kategori', KategoriLayananController::class);
    });

    // ---- Role: Pelanggan (Admin juga boleh melihat) ----
    Route::middleware('checkrole:Pelanggan,Admin')->group(function () {
        Route::get('/guest', [GuestController::class, 'index'])->name('guest.dashboard');
    });
});

Route::post('question/store', [QuestionController::class, 'store'])->name('question.store');

Route::get('/home', function () {
    return view('home');
});
