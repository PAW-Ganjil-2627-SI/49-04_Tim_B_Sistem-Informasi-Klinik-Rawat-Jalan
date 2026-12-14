<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\MedicalEquipmentController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/dokter/create', [DokterController::class, 'create'])->name('dokter.create');
        Route::post('/dokter', [DokterController::class, 'store'])->name('dokter.store');
        Route::get('/dokter/{dokter}/edit', [DokterController::class, 'edit'])->name('dokter.edit');
        Route::put('/dokter/{dokter}', [DokterController::class, 'update'])->name('dokter.update');
    });

    Route::delete('/dokter/{dokter}', [DokterController::class, 'destroy'])
        ->name('dokter.destroy')
        ->middleware('role:admin');

    Route::middleware('role:admin,petugas')->group(function () {
        Route::resource('buildings', BuildingController::class)->except('show');
        Route::resource('rooms', RoomController::class)->except('show');
        Route::resource('equipment', MedicalEquipmentController::class)
            ->except('show')
            ->parameters(['equipment' => 'medicalEquipment']);
    });

    // Modul Manajemen Pasien (Meyriska)
    Route::resource('pasiens', PasienController::class);
    Route::resource('obat', ObatController::class);
});
Route::get('/api/obat', function () {
    return \App\Models\Obat::all();
});

// API Pasien (Meyriska) - TP5
Route::get('/api/pasiens', function () {
    return \App\Models\Pasien::select('id', 'nama', 'jenis_kelamin', 'nomor_rekam_medis')->get();
});