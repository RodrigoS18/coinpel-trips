<?php

use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/vehicles', [VehicleController::class, 'index']);

Route::get('/vehicles/create', [VehicleController::class, 'create']);

Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show']);

Route::post('/vehicles', [VehicleController::class, 'store']);
