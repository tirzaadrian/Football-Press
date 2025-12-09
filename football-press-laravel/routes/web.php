<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KlubController;
use App\Http\Controllers\Admin\PemainController;
use App\Http\Controllers\Admin\PertandinganController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [MainController::class, 'index'])->name('home');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    
    // Admin Routes
    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // CRUD Routes for Klub
        Route::resource('klubs', KlubController::class);
        Route::get('/klubs/export/pdf', [KlubController::class, 'exportPdf'])->name('klubs.export.pdf');
        
        // Untuk Pemain (nanti kita buat)
        Route::resource('pemains', PemainController::class);
        
        // Untuk Pertandingan (nanti kita buat)
        Route::resource('pertandingans', PertandinganController::class);
    });
});