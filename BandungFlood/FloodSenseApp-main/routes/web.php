<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;

Route::get('/', fn () => view('welcome'));

// Routes untuk Assessment/Penilaian
Route::middleware(['web'])->group(function () {
    Route::get('/assessment', [AssessmentController::class, 'index'])->name('assessment.index');
    Route::post('/assessment', [AssessmentController::class, 'store'])->name('assessment.store');
    Route::get('/assessment/{fileName}', [AssessmentController::class, 'show'])->name('assessment.show');
    Route::get('/assessment/{fileName}/download', [AssessmentController::class, 'downloadPdf'])->name('assessment.download');
    Route::get('/assessments', [AssessmentController::class, 'listAssessments'])->name('assessment.list');
});

require __DIR__.'/auth.php';

require app_path('Modules/Masyarakat/Routes/web.php');
require app_path('Modules/Admin/Routes/web.php');




