<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\SupplierController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Akses lihat/cari untuk admin & pimpinan
    Route::middleware('role:admin,pimpinan')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
        Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])->name('stok-masuk.index');
        Route::get('/stok-keluar', [StokKeluarController::class, 'index'])->name('stok-keluar.index');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

    // Akses kelola penuh (tambah, edit, hapus) khusus admin
    Route::middleware('role:admin')->group(function (): void {
        Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
        Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

        Route::get('/supplier/create', [SupplierController::class, 'create'])->name('supplier.create');
        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        Route::get('/stok-masuk/create', [StokMasukController::class, 'create'])->name('stok-masuk.create');
        Route::post('/stok-masuk', [StokMasukController::class, 'store'])->name('stok-masuk.store');
        Route::delete('/stok-masuk/{stokMasuk}', [StokMasukController::class, 'destroy'])->name('stok-masuk.destroy');

        Route::get('/stok-keluar/create', [StokKeluarController::class, 'create'])->name('stok-keluar.create');
        Route::post('/stok-keluar', [StokKeluarController::class, 'store'])->name('stok-keluar.store');
        Route::delete('/stok-keluar/{stokKeluar}', [StokKeluarController::class, 'destroy'])->name('stok-keluar.destroy');

        Route::resource('pengguna', PenggunaController::class)->except(['show']);
    });
});
