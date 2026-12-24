<?php

use App\Http\Controllers\Api\GpsLocationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Penerima posisi GPS dari tracker di mobil atau HP driver. Autentikasi
| memakai token per mobil (header X-GPS-Token), bukan sesi login.
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('throttle:120,1')->group(function () {
    Route::post('gps/locations', [GpsLocationController::class, 'store'])
        ->name('api.gps.locations.store');
    Route::post('gps/locations/batch', [GpsLocationController::class, 'batch'])
        ->name('api.gps.locations.batch');
});
