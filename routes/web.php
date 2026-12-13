<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Guest\PasswordResetController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\PromoController;

/*
|--------------------------------------------------------------------------
| Route publik (bisa diakses siapa saja)
|--------------------------------------------------------------------------
*/
Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/home', function () {
    return view('home');
});

Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/guest', [GuestController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Authentication - hanya untuk yang BELUM login (middleware 'guest')
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'store'])->name('register.store');

    // Lupa password -> kirim link -> form password baru -> simpan
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

    // Login with Google (Laravel Socialite)
    Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
    Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

// URL lama /auth tetap bekerja (diarahkan ke /login)
Route::redirect('/auth', '/login');

// Logout wajib POST + CSRF, dan hanya untuk user yang sudah login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authorization - area Admin (harus login DAN role = Admin)
| Pelanggan yang mencoba masuk akan mendapat error 403.
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'checkrole:Admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // CRUD master data admin (Pertemuan 6)
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('produk', ProdukController::class)->except('show');

    // CRUD Eloquent & Query Builder
    Route::resource('ulasan', UlasanController::class)->except('show');   // Eloquent
    Route::resource('promo', PromoController::class)->except('show');     // Query Builder

    // CRUD User (Pertemuan 7)
    Route::resource('user', UserController::class)->except('show');
});
