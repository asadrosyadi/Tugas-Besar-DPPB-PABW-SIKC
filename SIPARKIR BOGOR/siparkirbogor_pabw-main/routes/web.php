<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LokasiController;
use App\Http\Controllers\User\ReservasiController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ReservasiController::class, 'index'])->name('dashboard');

    Route::get('/user/tiket', [ReservasiController::class, 'myTickets'])->name('user.tiket');

    Route::get('/admin/lokasi', [LokasiController::class, 'index'])->name('admin.lokasi.index');
    Route::post('/admin/lokasi', [LokasiController::class, 'store'])->name('admin.lokasi.store');
    Route::patch('/admin/lokasi/{lokasi}', [LokasiController::class, 'update'])->name('admin.lokasi.update');
    Route::delete('/admin/lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('admin.lokasi.destroy');

    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::patch('/reservasi/{reservasi}/finish', [ReservasiController::class, 'finish'])->name('reservasi.finish');

    Route::get('/aktivitas', [ReservasiController::class, 'history'])->name('user.aktivitas');
});

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';