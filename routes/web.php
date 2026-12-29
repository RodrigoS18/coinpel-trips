<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\VehicleController;
use App\Http\Middleware\EnsurePasswordIsChanged;
use Illuminate\Support\Facades\Route;

// Rotas exclusivas para visitantes.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');
});

// Rotas que exigem autenticação.
Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    Route::get('/change-password', [PasswordController::class, 'edit'])
        ->name('password.edit');

    Route::put('/change-password', [PasswordController::class, 'update'])
        ->middleware('throttle:password-actions')
        ->name('password.update');

    // Módulos disponíveis após a troca obrigatória de senha.
    Route::middleware(EnsurePasswordIsChanged::class)->group(function () {
        Route::get('/', function () {
            return redirect()->route('vehicles.index');
        })->name('home');

        Route::resource('vehicles', VehicleController::class);
        Route::resource('drivers', DriverController::class);
        Route::resource('trips', TripController::class);
        Route::resource('admins', AdminController::class);

        Route::get('/admins/{admin}/photo', [AdminController::class, 'photo'])
            ->name('admins.photo');

        Route::get('/drivers/{driver}/photo', [DriverController::class, 'photo'])
            ->name('drivers.photo');

        Route::patch('/trips/{trip}/cancel', [TripController::class, 'cancel'])
            ->name('trips.cancel');

        Route::patch('/admins/{admin}/promote', [AdminController::class, 'promote'])
            ->name('admins.promote');

        Route::patch('/admins/{admin}/demote', [AdminController::class, 'demote'])
            ->name('admins.demote');

        Route::patch('/admins/{admin}/reset-password', [
            AdminController::class,
            'resetPassword',
        ])
            ->middleware('throttle:password-actions')
            ->name('admins.reset-password');
    });
});
