<?php

use App\Http\Controllers\Api\LocationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/provinces', [LocationController::class, 'provinces']);
Route::get('/provinces/{provinceCode}/districts', [LocationController::class, 'districts']);
Route::get('/districts/{districtCode}/wards', [LocationController::class, 'wards']);
