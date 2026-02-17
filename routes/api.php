<?php

use App\Http\Controllers\Api\RateController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'timestamp' => now()->toIso8601String(),
    'version' => config('app.version', '1.0.0'),
]));

Route::middleware('throttle:60,1')->group(function () {
    Route::prefix('v1')->group(function () {
        Route::post('/rates', [RateController::class, 'calculate']);
    });

    Route::post('/rates', [RateController::class, 'calculate']);
});
