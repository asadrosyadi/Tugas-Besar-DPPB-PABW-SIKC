<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RescheduleController;
use App\Http\Controllers\UlasanBalasanController;
use App\Http\Controllers\AdminUlasanController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\BuktiReservasiController;

Route::get('/', function () {
    return view('home.landing');
})->name('home');

Route::get('/restaurants', [RestaurantController::class, 'index'])
    ->name('restaurants.index');

Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])
    ->name('restaurants.show');

Route::middleware('auth')->group(function () {

    Route::get(
        '/reservasi/{reservasi}/bayar',
        [PembayaranController::class, 'create']
    )->name('pembayaran.create');

    Route::post(
        '/reservasi/{reservasi}/bayar',
        [PembayaranController::class, 'store']
    )->name('pembayaran.store');
});

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/register/user', [RegisteredUserController::class, 'createUser'])
    ->middleware('guest')
    ->name('register.user');

Route::post('/register/user', [RegisteredUserController::class, 'storeUser'])
    ->middleware('guest');

Route::get('/register/restoran', [RegisteredUserController::class, 'createRestoran'])
    ->middleware('guest')
    ->name('register.restoran');

Route::post('/register/restoran', [RegisteredUserController::class, 'storeRestoran'])
    ->middleware('guest');

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->name('dashboard.user');

    Route::get('/reservasi/create', [ReservasiController::class, 'create'])
        ->name('reservasi.create');

    Route::post('/reservasi', [ReservasiController::class, 'store'])
        ->name('reservasi.store');

        Route::get('/reservasi/{reservasi}/payment', 
        [ReservasiController::class, 'paymentForm'])
        ->name('reservasi.payment');

    Route::post('/reservasi/{reservasi}/payment', 
        [ReservasiController::class, 'paymentStore'])
        ->name('reservasi.payment.store');
        Route::post(
        '/reservasi/{reservasi}/reschedule',
        [RescheduleController::class, 'store']
    )->name('reschedule.store');

      Route::get(
        '/reservasi/{reservasi}/reschedule',
        fn ($reservasi) => view('reservasi.reschedule', [
            'reservasi' => \App\Models\Reservasi::findOrFail($reservasi)
        ])
    )->name('reschedule.form');

        Route::post(
        '/ulasan',
        [UlasanController::class, 'store']
    )->name('ulasan.store');
     Route::get(
        '/dashboard/user/bukti-reservasi',
        [BuktiReservasiController::class, 'index']
    )->name('user.bukti-reservasi');

    Route::get(
        '/reservasi/{reservasi}/bukti',
        [BuktiReservasiController::class, 'download']
    )->name('reservasi.bukti.download');

    Route::get(
        '/reservasi/{reservasi}/bukti',
        [\App\Http\Controllers\BuktiReservasiController::class, 'download']
    )->name('reservasi.bukti.download');


});

Route::middleware(['auth', 'role:restoran'])->group(function () {

    Route::get('/dashboard/restoran', [DashboardController::class, 'restoran'])
        ->name('dashboard.restoran');

    Route::get('/dashboard/restoran/reservasi', [DashboardController::class, 'restoranReservasi'])
        ->name('dashboard.restoran.reservasi');

    Route::get('/dashboard/restoran/profil', [DashboardController::class, 'profilRestoran'])
        ->name('dashboard.restoran.profil');

    Route::put('/dashboard/restoran/profil', [DashboardController::class, 'updateProfilRestoran'])
        ->name('dashboard.restoran.profil.update');

    Route::post('/reservasi/{reservasi}/approve',
        [ReservasiController::class, 'approve']
    )->name('reservasi.approve');

    Route::post('/reservasi/{reservasi}/reject',
        [ReservasiController::class, 'reject']
    )->name('reservasi.reject');

    Route::post('/reservasi/{reservasi}/datang',
        [ReservasiController::class, 'datang']
    )->name('reservasi.datang');

     Route::post(
        '/pembayaran/{pembayaran}/approve',
        [PembayaranController::class, 'approve']
    )->name('pembayaran.approve');

    Route::post(
        '/dashboard/restoran/pembayaran/{pembayaran}/refund',
        [PembayaranController::class, 'refund']
    )->name('pembayaran.refund');

    Route::post(
        '/reschedule/{reschedule}/approve',
        [RescheduleController::class, 'approve']
    )->name('reschedule.approve');

    Route::post(
        '/reschedule/{reschedule}/reject',
        [RescheduleController::class, 'reject']
    )->name('reschedule.reject');

    Route::get(
        '/dashboard/restoran/reschedule',
        [RescheduleController::class, 'index']
    )->name('reschedule.index');

     Route::get(
        '/dashboard/restoran/laporan-uang-masuk',
        [\App\Http\Controllers\LaporanKeuanganController::class, 'uangMasuk']
    )->name('laporan.uangmasuk');

    Route::post(
        '/ulasan/{ulasan}/balas',
        [UlasanBalasanController::class, 'store']
    )->name('ulasan.balas');

    Route::get('/ajax/restaurants/search', [RestaurantController::class, 'ajaxSearch'])
    ->name('ajax.restaurants.search');

Route::get('/ajax/restaurants/rekomendasi', [RestaurantController::class, 'ajaxRekomendasi'])
    ->name('ajax.restaurants.rekomendasi');

    Route::get('/dashboard/restoran', [DashboardController::class, 'restoran'])
        ->name('dashboard.restoran');

    Route::get('/dashboard/restoran/ulasan', [DashboardController::class, 'ulasan'])
        ->name('dashboard.restoran.ulasan');

});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');

    Route::get('/dashboard/admin/restoran', [DashboardController::class, 'adminRestoran'])
        ->name('dashboard.admin.restoran');

    // Route::get('/dashboard/admin/reservasi', [DashboardController::class, 'adminReservasi'])
    //     ->name('dashboard.admin.reservasi');

        Route::delete(
        '/dashboard/admin/restoran/{restaurant}',
        [DashboardController::class, 'destroyRestaurant']
    )->name('admin.restaurants.destroy');


    Route::post(
        '/dashboard/admin/restoran/{restaurant}/verify',
        [DashboardController::class, 'verifyRestaurant']
    )->name('admin.restaurants.verify');

    Route::delete(
        '/ulasan/{ulasan}',
        [UlasanBalasanController::class, 'destroy']
    )->name('ulasan.hapus');

    Route::get('/dashboard/admin/ulasan', [AdminUlasanController::class, 'index'])
    ->name('dashboard.admin.ulasan');

Route::delete('/dashboard/admin/ulasan/{id}', [AdminUlasanController::class, 'destroy'])
    ->name('admin.ulasan.destroy');

    
});
