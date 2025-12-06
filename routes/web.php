<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('user')->group(function () {
    Route::get('/', [UserController::class, 'index']);
});

Route::prefix('car')->group(function () {
    Route::get('/', [CarController::class, 'index']);
});
