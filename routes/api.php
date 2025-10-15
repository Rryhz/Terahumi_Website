<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::post('/sensor-data', [SensorController::class, 'store']);

Route::prefix('sensor')->group(function () {
    Route::get('/latest', [SensorController::class, 'latest']);
    Route::get('/history', [SensorController::class, 'history']);
    Route::get('/chart-data', [SensorController::class, 'chartData']);
    Route::get('/statistics', [SensorController::class, 'statistics']);
});