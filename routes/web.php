<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanSpkController;
use App\Http\Controllers\MasterPetugasController;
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

        // Export Semua Data Laporan SPK ke PDF
    Route::get('/laporan-spk/export-pdf', [LaporanSpkController::class, 'exportPdf'])
        ->name('laporan-spk.export-pdf');

    // Master Petugas
    Route::get('/master-petugas', [MasterPetugasController::class, 'index'])
        ->name('master-petugas.index');

    Route::post('/master-petugas/import', [MasterPetugasController::class, 'import'])
        ->name('master-petugas.import');

    // Hapus semua harus sebelum route parameter
    Route::delete('/master-petugas/hapus-semua', [MasterPetugasController::class, 'destroyAll'])
        ->name('master-petugas.destroyAll');

    // Hapus satu data
    Route::delete('/master-petugas/{masterPetugas}', [MasterPetugasController::class, 'destroy'])
        ->name('master-petugas.destroy');
});



// Dashboard Petugas
Route::middleware(['auth', 'role:petugas'])->group(function () {

    Route::get('/petugas/dashboard', [DashboardController::class, 'petugas'])
    ->name('petugas.dashboard');

    Route::get('/laporan-spk/download-template', [LaporanSpkController::class, 'downloadTemplate'])
        ->name('laporan-spk.download-template');

    Route::post('/laporan-spk/preview', [LaporanSpkController::class, 'preview'])
        ->name('laporan-spk.preview');

    Route::post('/laporan-spk/store-excel', [LaporanSpkController::class, 'storeExcel'])
        ->name('laporan-spk.store-excel');

});

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::resource('laporan-spk', LaporanSpkController::class)
        ->names('laporan-spk');
});
