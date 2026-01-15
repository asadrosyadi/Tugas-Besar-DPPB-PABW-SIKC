<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PemesananController as AdminPemesananController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;

use App\Http\Controllers\Public\PemesananController as PengunjungPemesananController;
use App\Http\Controllers\Public\DashboardController;
use App\Http\Controllers\Public\InfoController;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->hasRole('admin')
            ? redirect('/admin')
            : redirect('/dashboard');
    }

    return view('auth.welcome');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::view('/tentang', 'pengunjung.tentang')->name('tentang');
    Route::get('/jelajahi', [\App\Http\Controllers\Public\JelajahiController::class, 'index'])
    ->name('jelajahi');

    Route::get('/jelajahi/{kategori}', [\App\Http\Controllers\Public\JelajahiController::class, 'show'])
    ->name('jelajahi.show');

    Route::get('/pakets', [DashboardController::class, 'pakets'])
        ->name('paket.list');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pemesanans', [PengunjungPemesananController::class, 'index'])
        ->name('pengunjung.pemesanans.index');

    Route::get('/pemesanan/{pemesanan}/ulasan/create', [App\Http\Controllers\UlasanController::class, 'create'])->name('ulasan.create');
    Route::post('/pemesanan/{pemesanan}/ulasan', [App\Http\Controllers\UlasanController::class, 'store'])->name('ulasan.store');

    Route::get('/pakets/{paket}/pesan', [PengunjungPemesananController::class, 'create'])
        ->name('pengunjung.pemesanans.create');

    Route::post('/pakets/{paket}/pesan', [PengunjungPemesananController::class, 'store'])
        ->name('pengunjung.pemesanans.store');

    Route::patch('/pemesanans/{pemesanan}/batal', [PengunjungPemesananController::class, 'cancel'])
        ->name('pengunjung.pemesanans.cancel');
    
    Route::get('/info', [InfoController::class, 'index'])->name('info.index');
    Route::get('/info/{berita:slug}', [InfoController::class, 'show'])->name('info.show');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/', fn () => view('admin.dashboard'))->name('admin.dashboard');

    Route::resource('kategoris', KategoriController::class)
        ->names('admin.kategoris');

    Route::resource('pakets', PaketController::class)
        ->names('admin.pakets');

    Route::get('/pemesanans', [AdminPemesananController::class, 'index'])
        ->name('admin.pemesanans.index');

    Route::patch('/pemesanans/{pemesanan}/status', [AdminPemesananController::class, 'updateStatus'])
        ->name('admin.pemesanans.status');
    
    Route::resource('beritas', AdminBeritaController::class)
        ->names('admin.beritas');
});
