<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PuskesmasController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\RekamMedisController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboards
    Route::get('/admin', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/user', [DashboardController::class, 'user'])->name('user.dashboard');

    // Puskesmas CRUD
    Route::get('puskesmas/create', [PuskesmasController::class, 'create'])->name('puskesmas.create');
    Route::post('puskesmas', [PuskesmasController::class, 'store'])->name('puskesmas.store');
    Route::get('puskesmas/{puskesma}/edit', [PuskesmasController::class, 'edit'])->name('puskesmas.edit');
    Route::put('puskesmas/{puskesma}', [PuskesmasController::class, 'update'])->name('puskesmas.update');
    Route::delete('puskesmas/{puskesma}', [PuskesmasController::class, 'destroy'])->name('puskesmas.destroy');

    // Poli & Dokter
    Route::resource('poli', PoliController::class);
    Route::resource('dokter', DokterController::class);

    // Antrian - SEKARANG destroy SUDAH AKTIF
    Route::resource('antrian', AntrianController::class);
    Route::post('antrian/{antrian}/cancel', [AntrianController::class, 'cancel'])->name('antrian.cancel');
    Route::post('antrian/call-next', [AntrianController::class, 'callNext'])->name('antrian.callNext');

    // Rekam medis
    Route::resource('rekam_medises', RekamMedisController::class);
});

// Public routes
Route::get('puskesmas', [PuskesmasController::class, 'index'])->name('puskesmas.index');
Route::get('puskesmas/{puskesma}', [PuskesmasController::class, 'show'])->name('puskesmas.show');

Route::post('/logout', function (Request $request) {
Auth::logout();
$request->session()->invalidate();
$request->session()->regenerateToken();
return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';