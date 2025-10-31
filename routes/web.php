<?php

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\DetailPesananController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pelanggan', PelangganController::class);
Route::get('/produk', [ProdukController::class, 'index']);
Route::resource('pesanan', PesananController::class);
Route::resource('detail-pesanan', DetailPesananController::class);

