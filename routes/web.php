<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\MediaController;

/*Route::middleware(['web'])->group(function () {
    Route::get('/media', [MediaController::class, 'showUploadForm'])->name('media.upload');
    Route::post('/media/process', [MediaController::class, 'processMedia'])->name('media.process');
});
*/


Route::get('/upload', [MediaController::class, 'showUploadForm'])->name('media.upload');
Route::post('/process', [MediaController::class, 'processMedia'])->name('media.process');
