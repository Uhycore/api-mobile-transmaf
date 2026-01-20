<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TripController;

Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API berhasil jalan 🎉',
    ]);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/cars', [CarController::class, 'getAllCars']);


Route::middleware('jwt')->get('/me/trips', [TripController::class, 'getMyTrips']);
Route::middleware('jwt')->post('/trips/{tripId}/departure', [TripController::class, 'updateDepartureTime']);
Route::middleware('jwt')->post('/trips/{tripId}/arrival', [TripController::class, 'uploadArrivalPhoto']);
Route::middleware('jwt')->post('/trips/{tripId}/return', [TripController::class, 'uploadReturnPhoto']);
Route::middleware('jwt')->post('/trips/{tripId}/notes', [TripController::class, 'updateNotes']);
Route::middleware('jwt')->post('/trips/{tripId}/complete', [TripController::class, 'updateTripCompletion']);
Route::middleware('jwt')->post('/trips', [TripController::class, 'addTrip']);
