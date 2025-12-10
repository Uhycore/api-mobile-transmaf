<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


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
