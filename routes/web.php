<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarnController;
use App\Http\Controllers\FarmActivityController;
use App\Http\Controllers\FarmDashboardController;
use App\Http\Controllers\FeedInventoryController;
use App\Http\Controllers\FeedScheduleController;
use App\Http\Controllers\LivestockController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('farm.dashboard'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [FarmDashboardController::class, 'index'])->name('farm.dashboard');
    Route::get('/laporan', [FarmDashboardController::class, 'report'])->name('farm.report');

    Route::post('/barns', [BarnController::class, 'store'])->name('barns.store');
    Route::put('/barns/{barn}', [BarnController::class, 'update'])->name('barns.update');
    Route::delete('/barns/{barn}', [BarnController::class, 'destroy'])->middleware('role:admin')->name('barns.destroy');

    Route::post('/livestocks', [LivestockController::class, 'store'])->name('livestocks.store');
    Route::put('/livestocks/{livestock}', [LivestockController::class, 'update'])->name('livestocks.update');
    Route::delete('/livestocks/{livestock}', [LivestockController::class, 'destroy'])->middleware('role:admin')->name('livestocks.destroy');

    Route::post('/feeds', [FeedInventoryController::class, 'store'])->name('feeds.store');
    Route::put('/feeds/{feed}', [FeedInventoryController::class, 'update'])->name('feeds.update');
    Route::delete('/feeds/{feed}', [FeedInventoryController::class, 'destroy'])->middleware('role:admin')->name('feeds.destroy');

    Route::post('/schedules', [FeedScheduleController::class, 'store'])->name('schedules.store');
    Route::delete('/schedules/{schedule}', [FeedScheduleController::class, 'destroy'])->name('schedules.destroy');

    Route::post('/vaccinations', [FarmActivityController::class, 'storeVaccination'])->name('vaccinations.store');
    Route::post('/weight-logs', [FarmActivityController::class, 'storeWeightLog'])->name('weight-logs.store');
    Route::post('/harvests', [FarmActivityController::class, 'storeHarvest'])->name('harvests.store');
});