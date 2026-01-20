<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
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
            $validated = $request->validate([
                'nup'          => 'nullable|string|max:64',
                'name'         => 'required|string|max:100',
                'plate_number' => 'required|string|max:20|unique:cars,plate_number',
                'type'         => 'nullable|string|max:255',
                'status'       => ['required', Rule::in(['available', 'maintenance'])],
                'description'  => 'nullable|string',
                'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            // default: belum ada gambar
            $imagePath = null;

            // kalau user upload gambar
            if ($request->hasFile('image')) {
                // simpan ke storage/app/public/cars -> "cars/namafile.jpg"
                $imagePath = $request->file('image')->store('cars', 'public');
            }

            Car::create([
                'nup'          => $validated['nup'] ?? null,
                'name'         => $validated['name'],
                'plate_number' => $validated['plate_number'],
                'image_url'    => $imagePath,                // <== simpan path hasil upload
                'type'         => $validated['type'] ?? null,
                'status'       => $validated['status'],
                'description'  => $validated['description'] ?? null,
            ]);

            return redirect()
                ->route('car.index')
                ->with('success', 'Data mobil berhasil ditambahkan');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            // kalau mau debug:
            // dd($e->getMessage());
            return redirect()
                ->route('car.index')
                ->with('error', 'Gagal menambahkan data mobil');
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
                'type'         => 'nullable|string|max:255',
                'status'       => ['required', Rule::in(['available', 'maintenance'])],
                'description'  => 'nullable|string',

                // FIELD BARU: file upload
                'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            // Default: pakai image lama
            $imagePath = $car->image_url;

            // Kalau user upload gambar baru
            if ($request->hasFile('image')) {

                // Hapus file lama kalau ada & masih exist
                if ($car->image_url && Storage::disk('public')->exists($car->image_url)) {
                    Storage::disk('public')->delete($car->image_url);
                }

                // Simpan file baru ke storage/app/public/cars
                // hasilnya: "cars/namafile.jpg"
                $imagePath = $request->file('image')->store('cars', 'public');
            }

            $car->update([
                'nup'          => $request->nup,
                'name'         => $request->name,
                'plate_number' => $request->plate_number,
                'image_url'    => $imagePath,            // <== ini sekarang path file di public disk
                'type'         => $request->type,
                'status'       => $request->status,
                'description'  => $request->description,
            ]);

            return redirect()
                ->route('car.index')
                ->with('success', 'Data mobil berhasil diperbarui');
        } catch (ModelNotFoundException $e) {
            return redirect()
                ->route('car.index')
                ->with('error', 'Data mobil tidak ditemukan');
        } catch (ValidationException $e) {
            return redirect()
                ->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            // Kalau mau debug:
            // dd($e->getMessage());
            return redirect()
                ->route('car.index')
                ->with('error', 'Gagal memperbarui data mobil');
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
