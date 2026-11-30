<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanSpkController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Login
Route::middleware('guest')->group(function () {

    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

    // Halaman Register
    Route::get('/register', [RegisterController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.process');


});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('admin.dashboard');

});



// Dashboard Petugas
Route::middleware(['auth', 'role:petugas'])->group(function () {

    Route::get('/petugas/dashboard', [DashboardController::class, 'petugas'])
    ->name('petugas.dashboard');

});

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::resource('laporan-spk', LaporanSpkController::class)
        ->names('laporan-spk');
});
