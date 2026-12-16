<?php

use App\Http\Controllers\HalamanController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', [HalamanController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::view('/tentang', 'publik.tentang')->name('tentang');

Route::get('/storage/produk/{file}', function (string $file) {
    return response()->file(storage_path('app/public/produk/'.$file));
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/produk/cetak', [ProdukController::class, 'cetak'])->name('produk.cetak');
    Route::resource('produk', ProdukController::class);
});