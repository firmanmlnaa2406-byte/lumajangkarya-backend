<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/{slug}', [KategoriController::class, 'show']);

Route::get('/umkm',[UmkmController::class,'index']);
Route::get('/umkm/{slug}',[UmkmController::class, 'show']);

Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/{slug}', [ProdukController::class, 'show']);
Route::get('/jasa', [JasaController::class, 'index']);
Route::get('/jasa/{slug}', [JasaController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/umkm-saya',[UmkmController::class, 'saya']);
    Route::post('/umkm',[UmkmController::class, 'store']);
    Route::put('/umkm-saya',[UmkmController::class, 'update']);
    Route::post('/produk', [ProdukController::class, 'store']);
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);

    Route::post('/jasa', [JasaController::class, 'store']);
    Route::put('/jasa/{id}', [JasaController::class, 'update']);
    Route::delete('/jasa/{id}', [JasaController::class, 'destroy']);

    Route::post('/produk/{id}/foto', [ProdukController::class, 'uploadFoto']);
    Route::post('/jasa/{id}/foto', [JasaController::class, 'uploadFoto']);
    Route::post('/umkm-saya/logo', [UmkmController::class, 'uploadLogo']);
});