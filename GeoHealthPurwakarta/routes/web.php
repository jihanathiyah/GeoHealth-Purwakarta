<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisFasilitasController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\StatistikController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('jenis-fasilitas', JenisFasilitasController::class);
    Route::resource('kecamatan', KecamatanController::class);
    Route::resource('fasilitas', FasilitasController::class);
    Route::resource('peta', PetaController::class);
    Route::get('/statistik', [StatistikController::class, 'index'])
        ->name('statistik');
});

require __DIR__ . '/auth.php';
