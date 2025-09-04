<?php

use App\Http\Controllers\Api\v1\ConversionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('auth.token')->group(function () {
    Route::post('/convert', [ConversionController::class, 'convert']);
    Route::get('/recent', [ConversionController::class, 'recent']);
    Route::get('/top', [ConversionController::class, 'top']);
});
