<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::post('/register', [ApiController::class, 'register']);
Route::post('/login', [ApiController::class, 'login']);
Route::get('/lokasi', [ApiController::class, 'getLokasi']);
Route::post('/reservasi', [ApiController::class, 'storeReservasi']);
Route::post('/reservasi/selesai', [ApiController::class, 'selesaikanReservasi']);
Route::get('/history', [ApiController::class, 'getHistory']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});