<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

// Tambahkan rute untuk produk di bawah ini
Route::resource('/products', ProductController::class);