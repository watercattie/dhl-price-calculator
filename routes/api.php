<?php

use App\Http\Controllers\Api\RateController;
use Illuminate\Support\Facades\Route;

Route::post('/rates', [RateController::class, 'calculate']);
