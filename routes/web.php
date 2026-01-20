<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthAdminController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('login-admin')->group(function () {
    Route::get('/', [AuthAdminController::class, 'index'])->name('admin.index');
    Route::post('/', [AuthAdminController::class, 'login'])->name('admin.login');
});

Route::post('/logout', [AuthAdminController::class, 'logout'])->name('admin.logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::prefix('user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('user.index');
        Route::post('update/{id}', [UserController::class, 'update'])->name('user.update');
    });

    Route::prefix('car')->group(function () {
        Route::get('/', [CarController::class, 'index'])->name('car.index');
        Route::post('/', [CarController::class, 'store'])->name('car.store');
        Route::post('update/{id}', [CarController::class, 'update'])->name('car.update');
        Route::delete('destroy/{id}', [CarController::class, 'destroy'])->name('car.destroy');
    });

    Route::prefix('trip')->group(function () {
        Route::get('/', [TripController::class, 'index'])->name('trips.index');
    });
});
