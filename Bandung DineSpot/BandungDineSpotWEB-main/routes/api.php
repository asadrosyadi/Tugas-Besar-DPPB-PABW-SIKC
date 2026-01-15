<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RestaurantController;
use App\Http\Controllers\Api\ReservasiController;
use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\UlasanController;
use App\Http\Controllers\Api\RescheduleController;
use App\Http\Controllers\Api\DashboardController;

Route::prefix('v1')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register/user', [AuthController::class, 'registerUser']);
    Route::post('/register/restoran', [AuthController::class, 'registerRestoran']);

    Route::get('/restaurants', [RestaurantController::class, 'index']);
    Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show']);
    Route::get('/restaurants/{restaurant}/ulasans', [UlasanController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::get('/dashboard/user', [DashboardController::class, 'userDashboard']);
        Route::get('/dashboard/restoran', [DashboardController::class, 'restoranDashboard']);
        Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard']);

        Route::get('/my-restaurant', [RestaurantController::class, 'myRestaurant']);
        Route::put('/my-restaurant', [RestaurantController::class, 'update']);

        Route::get('/reservasis', [ReservasiController::class, 'index']);
        Route::post('/reservasis', [ReservasiController::class, 'store']);
        Route::get('/reservasis/{reservasi}', [ReservasiController::class, 'show']);
        Route::post('/reservasis/{reservasi}/approve', [ReservasiController::class, 'approve']);
        Route::post('/reservasis/{reservasi}/reject', [ReservasiController::class, 'reject']);
        Route::post('/reservasis/{reservasi}/datang', [ReservasiController::class, 'markDatang']);
        Route::post('/reservasis/{reservasi}/tidak-datang', [ReservasiController::class, 'markTidakDatang']);

        Route::post('/reservasis/{reservasi}/pembayaran', [PembayaranController::class, 'store']);
        Route::post('/pembayarans/{pembayaran}/refund', [PembayaranController::class, 'refund']);

        Route::post('/ulasans', [UlasanController::class, 'store']);
        Route::get('/my-restaurant/ulasans', [UlasanController::class, 'myRestaurantUlasans']);
        Route::post('/ulasans/{ulasan}/balas', [UlasanController::class, 'balas']);
        Route::delete('/ulasans/{ulasan}', [UlasanController::class, 'destroy']);

        Route::get('/reschedules', [RescheduleController::class, 'index']);
        Route::post('/reservasis/{reservasi}/reschedule', [RescheduleController::class, 'store']);
        Route::post('/reschedules/{reschedule}/approve', [RescheduleController::class, 'approve']);
        Route::post('/reschedules/{reschedule}/reject', [RescheduleController::class, 'reject']);

        Route::get('/admin/restaurants', [DashboardController::class, 'adminRestaurants']);
        Route::post('/admin/restaurants/{restaurant}/verify', [DashboardController::class, 'verifyRestaurant']);
        Route::delete('/admin/restaurants/{restaurant}', [DashboardController::class, 'destroyRestaurant']);

        Route::get('/laporan-keuangan', [DashboardController::class, 'laporanKeuangan']);
    });
});
