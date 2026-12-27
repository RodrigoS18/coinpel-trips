<?php

use App\Http\Controllers\DriverController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('vehicles.index');
});

Route::resource('vehicles', VehicleController::class);
Route::resource('drivers', DriverController::class);

Route::get('/drivers/{driver}/photo', [DriverController::class, 'photo'])
    ->name('drivers.photo');
