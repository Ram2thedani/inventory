<?php

use App\Http\Controllers\Barang_keluarController;
use App\Http\Controllers\Barang_masukController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\JenisController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('jenis', JenisController::class);
Route::resource('barang_keluar', Barang_keluarController::class);
Route::resource('barang_masuk', Barang_masukController::class);
Route::resource('barang', BarangController::class);
