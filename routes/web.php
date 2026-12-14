<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');
        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])->name('peralatan.update');
        Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])->name('peralatan.destroy');
    });

    Route::post('/transaksi', [TransaksiPeminjamanController::class, 'store'])->name('transaksi.store');
    Route::put('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'update'])->name('transaksi.update');
    Route::patch('/transaksi/{transaksi}/kembali', [TransaksiPeminjamanController::class, 'kembali'])->name('transaksi.kembali');
    Route::delete('/transaksi/{transaksi}', [TransaksiPeminjamanController::class, 'destroy'])->name('transaksi.destroy');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
