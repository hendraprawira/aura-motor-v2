<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::resource('data-barang', BarangController::class);