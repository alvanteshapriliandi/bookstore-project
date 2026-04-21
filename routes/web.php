<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/form', [FormController::class, 'index']);
Route::post('/register', [FormController::class, 'register'])->name('register');
Route::get('/home', [HomeController::class, 'dashboard']);

Route::get('/booklovers', [BookController::class, 'index'])->name('booklovers.index');
Route::get('/booklovers/daftar', [BookController::class, 'daftar'])->name('booklovers.daftar');
Route::post('/booklovers/resume', [BookController::class, 'resume'])->name('booklovers.resume');

