<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\guestcontroller;

Route::post('question/store', [QuestionController::class, 'store'])
    ->name('question.store');

Route::get('/home', function () {
    return view('home');
});

Route::get('/', function () {
    return view('welcome');
});

// route admin
Route::get('/admin',[admincontroller::class,'index']);

//route guest
Route::get('/guest',[guestcontroller::class,'index']);