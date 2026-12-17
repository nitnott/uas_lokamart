<?php

use App\Http\Controllers\{AdminController, AkunController, AuthController, KategoriController, ProdukController, TokoController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('auth.login'));

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'pelanggan.dashboard'))->name('dashboard');

    Route::get('/admin/dashboard', [AkunController::class, 'admin'])->middleware('role:admin')->name('admin.dashboard');

    Route::middleware('role:pelanggan')->controller(AkunController::class)->group(function () {
        Route::get('/pelanggan/dashboard', 'pelanggan')->name('pelanggan.dashboard');
        Route::get('/pesanan', 'riwayat')->name('pesanan.index');
        Route::get('/pesanan/{pesanan}', 'detail')->name('pesanan.show');
        Route::get('/profil', 'profil')->name('profil');
        Route::put('/profil', 'simpanProfil');
    });
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori']);
    Route::resource('produk', ProdukController::class)->parameters(['produk' => 'produk']);
    Route::get('/pelanggan', [AdminController::class, 'pelanggan'])->name('pelanggan');
    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/{pesanan}', [AdminController::class, 'detail'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}', [AdminController::class, 'status'])->name('pesanan.status');
});

Route::middleware(['auth', 'role:pelanggan'])->controller(TokoController::class)->group(function () {
    Route::get('/toko', 'index')->name('toko');
    Route::get('/toko/{produk}', 'show')->name('toko.show');
    Route::get('/keranjang', 'keranjang')->name('keranjang');
    Route::post('/keranjang/{produk}', 'simpan')->name('keranjang.tambah');
    Route::put('/keranjang/{produk}', 'simpan')->name('keranjang.ubah');
    Route::delete('/keranjang/{id}', 'hapus')->whereNumber('id')->name('keranjang.hapus');
    Route::post('/checkout', 'checkout')->name('checkout');
});
