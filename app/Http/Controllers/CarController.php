<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {

        $cars = Car::all();
        return view('car.index', compact('cars'));
    }

    public function getAllCars()
    {
        try {
            $cars = Car::where('status', 'available')->get();
            return response()->json($cars);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to retrieve cars',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
