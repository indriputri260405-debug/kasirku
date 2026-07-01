<?php
// FILE: routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', fn() => redirect()->route('login'));

// ── AUTH ──────────────────────────────────────────────────
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── PROTECTED ─────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return auth()->user()->role === 'kasir'
            ? redirect()->route('kasir.index')
            : redirect()->route('admin.dashboard');
    })->name('dashboard');

    // ── KASIR ──────────────────────────────────────────────
    Route::get('/kasir',         [KasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir/simpan', [KasirController::class, 'simpanTransaksi'])->name('kasir.simpan');

    // ── ADMIN ──────────────────────────────────────────────
    Route::prefix('admin')->name('admin.')->group(function () {

        Route::get('/',  [AdminController::class, 'dashboard'])->name('dashboard');

        // Barang & Stok
        Route::get('/barang',              [AdminController::class, 'barang'])->name('barang');
        Route::post('/barang',             [AdminController::class, 'barangStore'])->name('barang.store');
        Route::put('/barang/{id}',         [AdminController::class, 'barangUpdate'])->name('barang.update');
        Route::delete('/barang/{id}',      [AdminController::class, 'barangDelete'])->name('barang.delete');

        // Transaksi
        Route::get('/transaksi',           [AdminController::class, 'transaksi'])->name('transaksi');
        Route::get('/transaksi/{id}',      [AdminController::class, 'transaksiDetail'])->name('transaksi.detail');

        // Laporan
        Route::get('/laporan',             [AdminController::class, 'laporan'])->name('laporan');

        // Pengeluaran
        Route::get('/pengeluaran',         [AdminController::class, 'pengeluaran'])->name('pengeluaran');
        Route::post('/pengeluaran',        [AdminController::class, 'pengeluaranStore'])->name('pengeluaran.store');
        Route::delete('/pengeluaran/{id}', [AdminController::class, 'pengeluaranDelete'])->name('pengeluaran.delete');

        // Pengaturan
        Route::get('/pengaturan',          [AdminController::class, 'pengaturan'])->name('pengaturan');
        Route::post('/pengaturan',         [AdminController::class, 'pengaturanStore'])->name('pengaturan.store');
        Route::put('/pengaturan/{id}',     [AdminController::class, 'pengaturanUpdate'])->name('pengaturan.update');
        Route::delete('/pengaturan/{id}',  [AdminController::class, 'pengaturanDelete'])->name('pengaturan.delete');
    });
});
