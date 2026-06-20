<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// 1. HALAMAN UTAMA
Route::get('/', function () {
    return view('welcome');
});

// 2. AKSES PUBLIK (TARUH DI SINI SAJA)
Route::get('/report/{uuid}', [TicketController::class, 'publicReport'])->name('report.public');
Route::post('/report/{uuid}/submit', [TicketController::class, 'storeReport'])
    ->middleware('throttle:3,1')
    ->name('report.submit');


// 3. AKSES TERPROTEKSI (WAJIB LOGIN)
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', [UnitController::class, 'index'])->name('dashboard');

    // Management Unit
    Route::get('/units/create', [UnitController::class, 'create'])->name('units.create');
    Route::post('/units', [UnitController::class, 'store'])->name('units.store');
    Route::get('/units/{uuid}', [UnitController::class, 'show'])->name('units.show'); // Halaman detail (khusus teknisi)
    Route::get('/units/{id}/edit', [UnitController::class, 'edit'])->name('units.edit');
    Route::patch('/units/{id}', [UnitController::class, 'update'])->name('units.update');

    // Update Status Tiket
    Route::patch('/tickets/{ticket}/update', [TicketController::class, 'updateStatus'])->name('technician.update');

    // Profile & Admin Lainnya
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/categories', [UnitController::class, 'storeCategory'])->name('categories.store');
    Route::post('/locations', [UnitController::class, 'storeLocation'])->name('locations.store');

    // HAPUS BARIS REPORT DI SINI JIKA MASIH ADA
});

require __DIR__.'/auth.php';