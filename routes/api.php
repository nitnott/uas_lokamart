<?php

use App\Http\Controllers\Api\{ProdukController, TransaksiController};
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.')->group(function () {
    Route::post('/login', [TransaksiController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/products', [ProdukController::class, 'index']);
    Route::get('/products/{produk}', [ProdukController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [TransaksiController::class, 'logout']);
        Route::post('/checkout', [TransaksiController::class, 'checkout'])->middleware('role:pelanggan');
        Route::middleware('role:admin')->controller(ProdukController::class)->group(function () {
            Route::post('/products', 'store');
            Route::put('/products/{produk}', 'update');
            Route::delete('/products/{produk}', 'destroy');
        });
    });
});
