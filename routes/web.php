<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriBukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;


// ========================================
// LOGIN
// ========================================

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');


// ========================================
// REGISTER
// ========================================

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');


// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ========================================
// SEMUA ROUTE DI BAWAH INI WAJIB LOGIN
// ========================================
Route::middleware('auth')->group(function () {

    // ----------------------------------------
    // DASHBOARD (khusus Admin & Petugas, Peminjam tidak punya dashboard)
    // ----------------------------------------
    Route::middleware(['role:Admin,Petugas'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

    // ----------------------------------------
    // BUKU (khusus Admin & Petugas)
    // ----------------------------------------
    Route::middleware(['role:Admin,Petugas'])->group(function () {
        Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
        Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::get('/buku/{buku}/edit', [BukuController::class, 'edit'])->name('buku.edit');
        Route::put('/buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');

        // Kategori Buku
        Route::resource('kategori', KategoriBukuController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });

    // ----------------------------------------
    // PINJAM BUKU (khusus role Peminjam)
    // pakai controller & method yang sama dengan Peminjaman (create/store)
    // ----------------------------------------
    Route::middleware(['role:Peminjam'])->group(function () {
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
            ->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])
            ->name('peminjaman.store');
    });

    // ----------------------------------------
    // PEMINJAMAN (list, show, update, destroy)
    // isi datanya sudah difilter per-role di dalam controller
    // ----------------------------------------
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');
    Route::put('/peminjaman/{peminjaman}', [PeminjamanController::class, 'update'])
        ->name('peminjaman.update');
    Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
        ->name('peminjaman.destroy');

    // ----------------------------------------
    // LAPORAN (khusus Admin)
    // ----------------------------------------
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });

});