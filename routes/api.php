<?php

use App\Http\Controllers\Api\ItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Api\KonsumenController; // <-- Kembalikan seperti ini

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route untuk "Read" semua item
Route::get('/items', [ItemController::class, 'index']);

// Route untuk "Insert" item baru
Route::post('/items', [ItemController::class, 'store']);

// Route untuk "Read" item berdasarkan ID 
Route::get('/items/{item}', [ItemController::class, 'show']);

// Route untuk "Update" item berdasarkan ID
Route::put('/items/{m}', [ItemController::class, 'update']);

Route::patch('/items/{item}', [ItemController::class, 'update']);

// Route untuk "Delete" item berdasarkan ID 
Route::delete('/items/{item}', [ItemController::class, 'destroy']);

Route::apiResource('konsumens', KonsumenController::class);