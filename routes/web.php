<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\App\RomanNumberManagementController;

Route::get('/roman-ui', [RomanNumberManagementController::class, 'index']);


