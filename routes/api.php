<?php

use App\Http\Controllers\LaporanPelaporController;
use Illuminate\Support\Facades\Route;

// Public API
Route::get('/laporan', [LaporanPelaporController::class, 'getReports']);
