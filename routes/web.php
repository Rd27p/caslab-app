<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'loginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman setelah login
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
