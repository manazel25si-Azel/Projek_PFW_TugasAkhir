<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Guest\AuthController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UlasanController;
use App\Http\Controllers\Admin\PromoController;

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/home', function () {
    return view('home');
});


// route admin
Route::get('/admin',[AdminController::class,'index'])->name('admin.dashboard');

// CRUD master data admin (Pertemuan 6)
Route::resource('kategori', KategoriController::class)->except('show');
Route::resource('pelanggan', PelangganController::class)->except('show');
Route::resource('produk', ProdukController::class)->except('show');

// CRUD Eloquent & Query Builder
Route::resource('ulasan', UlasanController::class)->except('show');   // Eloquent
Route::resource('promo', PromoController::class)->except('show');     // Query Builder

// CRUD User (Pertemuan 7)
Route::resource('user', UserController::class)->except('show');

// route guest (Pertemuan 8 - Quiz)
Route::get('/', [GuestController::class, 'index'])->name('home');
Route::get('/guest', [GuestController::class, 'index']);

Route::get('/auth', [AuthController::class, 'login'])->name('login');
Route::post('/auth', [AuthController::class, 'authenticate'])->name('login.process');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');
