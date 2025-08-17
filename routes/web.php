<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Utama adalah Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// --- Rute untuk Produk ---
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/tambah', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/{id}', [ProdukController::class, 'show'])->name('produk.show');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');

// --- Rute untuk Supplier ---
Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
Route::get('/supplier/tambah', [SupplierController::class, 'create'])->name('supplier.create');
Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
Route::get('/supplier/{id}', [SupplierController::class, 'show'])->name('supplier.show');
Route::get('/supplier/{id}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');
Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

// --- Rute untuk Pembelian ---
Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
Route::get('/pembelian/tambah', [PembelianController::class, 'create'])->name('pembelian.create');
Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
Route::get('/pembelian/{id}', [PembelianController::class, 'show'])->name('pembelian.show');
Route::get('/pembelian/{id}/edit', [PembelianController::class, 'edit'])->name('pembelian.edit');
Route::put('/pembelian/{id}', [PembelianController::class, 'update'])->name('pembelian.update');
Route::delete('/pembelian/{id}', [PembelianController::class, 'destroy'])->name('pembelian.destroy');
Route::put('/pembelian/{id}/terima', [PembelianController::class, 'terima'])->name('pembelian.terima');

// --- Rute untuk Gudang ---
Route::get('/gudang', [GudangController::class, 'index'])->name('gudang.index');
Route::get('/gudang/tambah', [GudangController::class, 'create'])->name('gudang.create');
Route::post('/gudang', [GudangController::class, 'store'])->name('gudang.store');
Route::get('/gudang/{id}/edit', [GudangController::class, 'edit'])->name('gudang.edit');
Route::put('/gudang/{id}', [GudangController::class, 'update'])->name('gudang.update');
Route::delete('/gudang/{id}', [GudangController::class, 'destroy'])->name('gudang.destroy');

// --- Rute untuk Stok ---
Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
Route::get('/stok/sesuaikan', [StokController::class, 'showAdjustForm'])->name('stok.adjust.create');
Route::post('/stok/sesuaikan', [StokController::class, 'storeAdjustment'])->name('stok.adjust.store');

require __DIR__.'/auth.php';