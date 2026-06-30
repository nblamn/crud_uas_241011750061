<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\PublicController;

// PUBLIC — bisa diakses tanpa login
Route::get('/', [PublicController::class, 'index'])->name('home');

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PROTECTED — harus login dulu
Route::middleware('auth')->group(function () {
    Route::resource('desserts', DessertController::class);
    Route::get('desserts-pdf', [DessertController::class, 'exportPdf'])->name('desserts.pdf');
});