<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UploadController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/homepage', [BookingController::class, 'view'])->name('admindashboard');

    Route::get('/admin/update', function () {
        return view('admin.Update');
    })->name('update');

    Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');

    Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])->name('upload.destroy');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');
});

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user/homepage', function () {
        return view('LandingPage');
    })->name('landingpage');


    Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');

    // SUBMIT BOOKING
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

    Route::get('/blog', [UploadController::class, 'show'])->name('blog');

    // Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');

    // Route::delete('/upload/{upload}', [UploadController::class, 'destroy'])
    //     ->name('upload.destroy');



});




require __DIR__.'/auth.php';
