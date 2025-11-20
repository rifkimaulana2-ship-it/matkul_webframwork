<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;

// Route untuk Halaman Utama/CV
Route::get('/', [CvController::class, 'index'])->name('cv.index');

