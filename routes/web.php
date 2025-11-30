<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\ControllerPertemuan9;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute default, kita arahkan ke halaman pengiriman
Route::get('/', [PengirimanController::class, 'index'])->name('home');

// Rute untuk semua CRUD (Create, Read, Update, Delete)
// Perintah ini otomatis membuat route:
// - gudang.index (GET)
// - gudang.create (GET)
// - gudang.store (POST)
// - gudang.edit (GET)
// - gudang.update (PUT/PATCH)
// - gudang.destroy (DELETE)
// - gudang.show (GET)

Route::resource('gudang', GudangController::class);
Route::resource('kendaraan', KendaraanController::class);
Route::resource('produk', ProdukController::class);
Route::resource('pengiriman', PengirimanController::class);

// === TUGAS PERTEMUAN 9 ===
Route::get('/tugas91', [ControllerPertemuan9::class, 'tugas91']);