<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nup'          => 'nullable|string|max:64',
                'name'         => 'required|string|max:100',
                'plate_number' => 'required|string|max:20|unique:cars,plate_number',
                'image_url'    => 'nullable|string|max:255',
                'type'         => 'nullable|string|max:255',
                'status'       => ['required', Rule::in(['available', 'maintenance'])],
                'description'  => 'nullable|string',
            ]);

            Car::create([
                'nup'          => $request->nup,
                'name'         => $request->name,
                'plate_number' => $request->plate_number,
                'image_url'    => $request->image_url,
                'type'         => $request->type,
                'status'       => $request->status,
                'description'  => $request->description,
            ]);

            return redirect()
                ->route('car.index')
                ->with('success', 'Data mobil berhasil ditambahkan ');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Gagal menambahkan data mobil ');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $car = Car::findOrFail($id);

            $request->validate([
                'nup'          => 'nullable|string|max:64',
                'name'         => 'required|string|max:100',
                'plate_number' => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('cars', 'plate_number')->ignore($car->id),
                ],

                'image_url'    => 'nullable|string|max:255',
                'type'         => 'nullable|string|max:255',
                'status'       => ['required', Rule::in(['available', 'maintenance'])],
                'description'  => 'nullable|string',
            ]);

            $car->update([
                'nup'          => $request->nup,
                'name'         => $request->name,
                'plate_number' => $request->plate_number,
                'image_url'    => $request->image_url,
                'type'         => $request->type,
                'status'       => $request->status,
                'description'  => $request->description,
            ]);

            return redirect()
                ->route('car.index')
                ->with('success', 'Data mobil berhasil diperbarui ');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Data mobil tidak ditemukan ');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Gagal memperbarui data mobil ');
        }
    }

    public function destroy($id)
    {
        try {
            $car = Car::findOrFail($id);
            $car->delete();

            return redirect()
                ->route('car.index')
                ->with('success', 'Data mobil berhasil dihapus ');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Data mobil tidak ditemukan ');
        } catch (\Exception $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Gagal menghapus data mobil ');
        }
    }
}
