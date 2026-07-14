<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StuntingPredictionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// 1. Halaman Landing Page (Bisa diakses siapa saja / tanpa login)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// 2. Halaman Dashboard Bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Kumpulan Route yang DIAMANKAN dengan sistem login (Middleware Auth)
Route::middleware('auth')->group(function () {

    // Route untuk Fitur Stunting Anda
    Route::get('/stunting', [StuntingPredictionController::class, 'index'])->name('stunting.index');
    Route::get('/stunting/create', [StuntingPredictionController::class, 'create'])->name('stunting.create');
    Route::post('/stunting', [StuntingPredictionController::class, 'store'])->name('stunting.store');
    Route::get('/stunting/{stunting}', [StuntingPredictionController::class, 'show'])->name('stunting.show');

    // Route untuk Profile User (Bawaan Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// File auth.php ini digenerate otomatis oleh Breeze (berisi route /login, /register, dll)
require __DIR__ . '/auth.php';