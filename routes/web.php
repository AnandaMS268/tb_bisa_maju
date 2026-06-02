<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PeringatanController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\SaldoController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SummaryController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/katalog', [LandingController::class, 'katalog'])->name('katalog');

// Public request barang (dari halaman katalog)
Route::post('/request-barang', [PermintaanController::class, 'store'])->name('request.barang');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard — authenticated
Route::prefix('dashboard')->middleware('auth')->name('dashboard.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Stok — Admin, Manager & CS
    Route::middleware('role:Admin,Manager,CS')->group(function () {
        Route::resource('stok', StokController::class);
    });

    // Transaksi — all roles
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/buat', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::post('transaksi/akhiri', [TransaksiController::class, 'akhiri'])->name('transaksi.akhiri');

    // Summary — Manager only
    Route::middleware('role:Manager')->prefix('summary')->name('summary.')->group(function () {
        Route::get('/', [SummaryController::class, 'index'])->name('index');
        Route::post('unlock', [SummaryController::class, 'unlock'])->name('unlock');
        Route::get('export', [SummaryController::class, 'export'])->name('export');
        Route::get('data', [SummaryController::class, 'getData'])->name('data');
    });

    // Peringatan — Admin, Manager & CS
    Route::middleware('role:Admin,Manager,CS')->prefix('peringatan')->name('peringatan.')->group(function () {
        Route::get('/', [PeringatanController::class, 'index'])->name('index');
        Route::post('request-stok/{barang}', [PeringatanController::class, 'requestStok'])->name('request-stok');
        Route::post('send/{peringatan}', [PeringatanController::class, 'sendRequest'])->name('send');
        Route::post('done/{peringatan}', [PeringatanController::class, 'markDone'])->name('done');
    });

    // Permintaan — all roles
    Route::get('permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');

    // Saldo — Manager only
    Route::middleware('role:Manager')->prefix('saldo')->name('saldo.')->group(function () {
        Route::get('/', [SaldoController::class, 'index'])->name('index');
        Route::post('unlock', [SaldoController::class, 'unlock'])->name('unlock');
        Route::post('set-awal', [SaldoController::class, 'setSaldoAwal'])->name('set-awal');
        Route::post('pengeluaran', [SaldoController::class, 'storePengeluaran'])->name('pengeluaran');
    });
});
