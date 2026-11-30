<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\TipeKamarController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Login/logout dari laravel/ui. Registrasi publik dimatikan (akun dibuat lewat seeder).
Auth::routes(['register' => false, 'reset' => false, 'verify' => false]);

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::redirect('/home', '/dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---- Dapat diakses admin dan petugas ----
    Route::resource('tipe-kamar', TipeKamarController::class)
        ->parameters(['tipe-kamar' => 'tipeKamar'])
        ->only(['index']);

    Route::resource('kamar', KamarController::class)
        ->parameters(['kamar' => 'kamar'])
        ->only(['index']);

    Route::resource('penghuni', PenghuniController::class)
        ->parameters(['penghuni' => 'penghuni'])
        ->except(['show', 'destroy']);
    Route::patch('penghuni/{penghuni}/keluar', [PenghuniController::class, 'keluar'])->name('penghuni.keluar');

    Route::get('pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('pembayaran/generate', [PembayaranController::class, 'generate'])->name('pembayaran.generate');
    Route::patch('pembayaran/{pembayaran}/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');

    // ---- Khusus admin ----
    Route::middleware('role:admin')->group(function () {
        Route::resource('tipe-kamar', TipeKamarController::class)
            ->parameters(['tipe-kamar' => 'tipeKamar'])
            ->except(['index', 'show']);

        Route::resource('kamar', KamarController::class)
            ->parameters(['kamar' => 'kamar'])
            ->except(['index', 'show']);

        Route::delete('penghuni/{penghuni}', [PenghuniController::class, 'destroy'])->name('penghuni.destroy');

        Route::resource('pembayaran', PembayaranController::class)
            ->parameters(['pembayaran' => 'pembayaran'])
            ->except(['index', 'show']);
    });
});
