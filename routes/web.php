<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FlowerController;
use App\Http\Controllers\Auth\LoginController;



Route::get('/form', [FormController::class, 'index']);
Route::post('/form/register', [FormController::class, 'register'])->name('form.register');
Route::get('/home', [HomeController::class, 'dashboard']);

Route::get('/booklovers', [BookController::class, 'index'])->name('booklovers.index');
Route::get('/booklovers/daftar', [BookController::class, 'daftar'])->name('booklovers.daftar');
Route::post('/booklovers/resume', [BookController::class, 'resume'])->name('booklovers.resume');


Route::middleware(['auth'])->group(function () {

    Route::get('/', DashboardController::class);
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('/flowers', FlowerController::class);
});


Auth::routes(['register' => false]);

Route::get('/register', function () {
    return redirect()->route('login');
});

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
