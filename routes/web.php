<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Guest\GuestController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/home', function () {
    return view('home');
});

Route::get('/', function () {
    return view('welcome');
});

// route admin
Route::get('/admin',[AdminController::class,'index'])->name('admin.dashboard');

// CRUD master data admin (Pertemuan 6)
Route::resource('kategori', KategoriController::class)->except('show');
Route::resource('pelanggan', PelangganController::class)->except('show');
Route::resource('produk', ProdukController::class)->except('show');

// CRUD User (Pertemuan 7)
Route::resource('user', UserController::class)->except('show');

//route guest
Route::get('/guest',[GuestController::class,'index']);