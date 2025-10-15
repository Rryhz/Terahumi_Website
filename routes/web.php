<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::get('/', function () {
    return view('dashboard');
});

// API Routes untuk ESP32
Route::post('/api/sensor-data', [SensorController::class, 'store']);

// API Routes untuk Dashboard
Route::prefix('api/sensor')->group(function () {
    Route::get('/latest', [SensorController::class, 'latest']);
    Route::get('/history', [SensorController::class, 'history']);
    Route::get('/chart-data', [SensorController::class, 'chartData']);
    Route::get('/statistics', [SensorController::class, 'statistics']);
});

Route::get('/test-api', function () {
    $latest = \App\Models\SensorData::latest()->first();
    return response()->json([
        'status' => 'ok',
        'data' => $latest
    ]);
});