<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KlaimGantiRugiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\TarifJarakController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('tarif-jarak', TarifJarakController::class)->except(['show', 'create', 'edit']);

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/orders/{order}/nota', [OrderController::class, 'nota'])->name('orders.nota');

    Route::post('/orders/{order}/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::post('/orders/{order}/klaim', [KlaimGantiRugiController::class, 'store'])->name('klaim.store');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::put('/pengaturan/karyawan/{user}', [PengaturanController::class, 'updateKaryawan'])->name('pengaturan.karyawan');
    Route::put('/pengaturan/pin', [PengaturanController::class, 'updatePin'])->name('pengaturan.pin');
});

require __DIR__ . '/auth.php';
