<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('proses_login');

});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('portofolio.dashboard');
    })->name('dashboard');

    // Data Guru
    Route::get('/guru', function () {
        return view('portofolio.guru');
    })->name('guru');

    // Profil Jurusan
    Route::get('/profil', function () {
        return view('portofolio.profil');
    })->name('profil');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
