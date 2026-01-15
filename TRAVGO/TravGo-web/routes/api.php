<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaketController;
use App\Http\Controllers\Api\PemesananController;
use App\Http\Controllers\Api\UlasanController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\BeritaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/pakets', [PaketController::class, 'index']);
Route::get('/pakets/{id}', [PaketController::class, 'show']);

Route::get('/kategoris', [KategoriController::class, 'index']);
Route::get('/kategoris/{id}', [KategoriController::class, 'show']);

Route::get('/beritas', [BeritaController::class, 'index']);
Route::get('/beritas/{id}', [BeritaController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/pemesanans', [PemesananController::class, 'index']);
    Route::post('/pemesanans', [PemesananController::class, 'store']);
    Route::get('/pemesanans/{id}', [PemesananController::class, 'show']);

    Route::post('/ulasans', [UlasanController::class, 'store']);
});

