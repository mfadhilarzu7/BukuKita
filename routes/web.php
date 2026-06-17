<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/api/isbn/{isbn}', [BukuController::class, 'fetchISBN']);
    Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');

    // Admin routes secured by role:petugas
    Route::middleware('role:petugas')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('buku', BukuController::class);

        // Peminjaman and return routes
        Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
        Route::post('peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

        // Fines routes
        Route::get('denda', [PeminjamanController::class, 'dendaIndex'])->name('denda.index');
        Route::post('denda/{denda}/bayar', [PeminjamanController::class, 'dendaBayar'])->name('denda.bayar');

        // Users routes
        Route::get('pengguna', [PeminjamanController::class, 'penggunaIndex'])->name('pengguna.index');

        // Export CSV report
        Route::get('ekspor-laporan', [PeminjamanController::class, 'eksporLaporan'])->name('ekspor-laporan');
    });
});

require __DIR__.'/auth.php';