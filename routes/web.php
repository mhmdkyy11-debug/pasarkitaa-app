<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('beranda');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.show');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:8,1');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');

    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang');
    Route::post('/keranjang/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{keranjang}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{keranjang}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

    Route::get('/checkout', [CheckoutController::class, 'form'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'simpan'])->name('checkout.simpan');

    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::get('/pesanan/{pesanan}/bayar', [PembayaranController::class, 'show'])->name('bayar');
    Route::post('/pesanan/{pesanan}/bayar', [PembayaranController::class, 'konfirmasi'])->name('bayar.konfirmasi');
    Route::post('/pesanan/{pesanan}/batal', [PembayaranController::class, 'batal'])->name('pesanan.batal');

    Route::prefix('admin')->name('admin.')->middleware(AdminOnly::class)->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('produk', Admin\ProdukController::class)->except('show');
        Route::get('/pesanan', [Admin\PesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', [Admin\PesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/lanjut', [Admin\PesananController::class, 'lanjut'])->name('pesanan.lanjut');
        Route::post('/pesanan/{pesanan}/batal', [Admin\PesananController::class, 'batal'])->name('pesanan.batal');
    });
});
