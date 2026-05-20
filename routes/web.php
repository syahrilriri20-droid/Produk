<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;

Route::get('/', function () {
    return redirect('/produk');
});

Route::get('/produk', [ProdukController::class, 'index']);

Route::get('/produk/create', [ProdukController::class, 'create']);

Route::post('/produk/store', [ProdukController::class, 'store']);

Route::get('/produk/edit/{id}', [ProdukController::class, 'edit']);

Route::post('/produk/update/{id}', [ProdukController::class, 'update']);

Route::get('/produk/delete/{id}', [ProdukController::class, 'delete']);