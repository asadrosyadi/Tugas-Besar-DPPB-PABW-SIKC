<?php

use App\Http\Controllers\UserApiController;
use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\DokterApiController;
use App\Http\Controllers\PuskesmasApiController;
use App\Http\Controllers\PoliApiController;

// Authentication
Route::post('/login', [AuthApiController::class, 'login']);
Route::post('/register', [AuthApiController::class, 'register']);

// Protected API routes (require sanctum token)
Route::middleware('auth:sanctum')->name('api.')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // User management
    Route::apiResource('users', UserApiController::class);

    // Application resources
    Route::apiResource('dokters', DokterApiController::class);
    Route::apiResource('puskesmas', PuskesmasApiController::class);
    Route::apiResource('polis', PoliApiController::class);
});