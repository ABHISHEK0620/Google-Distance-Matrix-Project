<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DistanceController;

// UI Page
Route::get('/', fn() => view('distance.index'));

// Rate limited API routes
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/distance/calculate', [DistanceController::class, 'calculate']);
});

// Fetch async result
Route::get('/distance/result', [DistanceController::class, 'fetchResult']);
