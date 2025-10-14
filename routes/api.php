<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NavigasiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/lokasi/all', [NavigasiController::class, 'getAllLokasi'])->name('api.lokasi.all');
Route.get('/rute/search', [NavigasiController::class, 'search'])->name('api.rute.search');