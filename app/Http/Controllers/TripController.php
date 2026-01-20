<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use App\Helpers\ReverseGeocode;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;


class TripController extends Controller
{
    public function index()
    {
        $trips = Trip::with('car', 'user')->get();

        $trips->transform(function ($trip) {
            $trip->location_arrived_address =
                ReverseGeocode::fromLatLng($trip->location_arrived);

            $trip->location_return_address =
                ReverseGeocode::fromLatLng($trip->location_return);

            return $trip;
        });

        return view('trip.index', compact('trips'));
    }


    // API 
    public function getMyTrips(): JsonResponse
    {
        $userId = request()->user()->id;

        $trips = Trip::where('user_id', $userId)
            ->whereNotIn('current_stage', ['completed', 'canceled'])
            ->with([
                'car',
                'user'
            ])
            ->orderByDesc('created_at')
            ->get();

        $trips->transform(function ($trip) {

            $arrivedAddress = null;
            $returnAddress  = null;

            // reverse geocode hanya kalau ada koordinat
            if (!empty($trip->location_arrived)) {
                $arrivedAddress = ReverseGeocode::fromLatLng($trip->location_arrived);
            }

            if (!empty($trip->location_return)) {
                $returnAddress = ReverseGeocode::fromLatLng($trip->location_return);
            }

            return [
                'id' => $trip->id,
                'name' => $trip->name,
                'travel_destination' => $trip->travel_destination,
                'passenger' => $trip->passenger,

                'depart_time' => $trip->depart_time,
                'arrived_time' => $trip->arrived_time,
                'return_time' => $trip->return_time,

                'location_arrived' => $trip->location_arrived,
                'location_return' => $trip->location_return,
                'location_arrived_address' => $arrivedAddress,
                'location_return_address' => $returnAddress,

                'arrival_photo' => $trip->arrival_photo,
                'return_photo' => $trip->return_photo,

                'current_stage' => $trip->current_stage,
                'notes' => $trip->notes,

                'user_id' => $trip->user_id,
                'car_id' => $trip->car_id,

                'car' => $trip->car,
                'user' => $trip->user,

                'created_at' => $trip->created_at,
                'updated_at' => $trip->updated_at,
            ];
        });

        return response()->json($trips);
    }


    public function addTrip(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'travel_destination' => 'required|string|max:255',
                'passenger' => 'required|string|max:255',
                'user_id' => 'required|integer',
                'car_id' => 'required|integer',
            ]);

            // 1) Cek apakah user masih punya trip yang belum selesai
            // Anggap selesai kalau current_stage === 'complete'
            $hasUnfinishedTrip = Trip::query()
                ->where('user_id', $validated['user_id'])
                ->where('current_stage', '!=', 'completed')
                ->exists();

            if ($hasUnfinishedTrip) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ada perjalanan yang harus diselesaikan terlebih dahulu.'
                ], 409); // Conflict
            }

            // 2) Buat trip baru
            $trip = Trip::create([
                'name' => $validated['name'],
                'travel_destination' => $validated['travel_destination'],
                'passenger' => $validated['passenger'],
                'user_id' => $validated['user_id'],
                'car_id' => $validated['car_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trip berhasil ditambahkan',
                'data' => $trip
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Add Trip Error', [
                'message' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menambahkan trip'
            ], 500);
        }
    }

    private function saveToPublicUploads(UploadedFile $file, string $subfolder): string
    {
        // contoh hasil: public/uploads/arrival_photos
        $dir = public_path("uploads/{$subfolder}");

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = $file->getClientOriginalExtension();
        $ext = $ext ? strtolower($ext) : 'jpg';

        $filename = time() . '_' . Str::random(12) . '.' . $ext;

        // simpan langsung ke public/
        $file->move($dir, $filename);

        // yang disimpan ke DB (RELATIF, tanpa leading slash)
        return "uploads/{$subfolder}/{$filename}";
    }



    public function uploadArrivalPhoto(Request $request, $tripId)
    {
        try {
            $request->validate([
                'arrival_photo' => 'required|image',
                'lat' => 'required|numeric',
                'lng' => 'required|numeric',
            ]);

            $trip = Trip::where('id', $tripId)
                ->where('user_id', $request->user()->id)
                ->with('car', 'user')
                ->firstOrFail();

            $file = $request->file('arrival_photo');

            // ✅ simpan langsung ke public/uploads/arrival_photos
            $path = $this->saveToPublicUploads($file, 'arrival_photos');

            $location = $request->lat . ',' . $request->lng;

            $trip->update([
                'arrival_photo'    => $path, // contoh: uploads/arrival_photos/xxx.jpg
                'location_arrived' => $location,
                'arrived_time'     => now(),
                'current_stage'    => 'arrived_destination',
            ]);

            return response()->json([
                'message' => 'Foto tiba di tujuan berhasil diupload',
                'trip' => $trip
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Trip tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat upload foto tiba',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function uploadReturnPhoto(Request $request, $tripId)
    {
        try {
            $request->validate([
                'return_photo' => 'required|image',
                'lat' => 'required|numeric',
                'lng' => 'required|numeric',
            ]);

            $trip = Trip::where('id', $tripId)
                ->where('user_id', $request->user()->id)
                ->with('car', 'user')
                ->firstOrFail();

            $file = $request->file('return_photo');

            // ✅ simpan langsung ke public/uploads/return_photos
            $path = $this->saveToPublicUploads($file, 'return_photos');

            $location = $request->lat . ',' . $request->lng;

            $trip->update([
                'return_photo'     => $path, // contoh: uploads/return_photos/xxx.jpg
                'location_return'  => $location,
                'return_time'      => now(),
                'current_stage'    => 'arrived_office',
            ]);

            return response()->json([
                'message' => 'Foto tiba kembali di balai berhasil diupload',
                'trip' => $trip
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Trip tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat upload foto kembali',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateDepartureTime(Request $request, $tripId)
    {
        try {
            $request->validate([
                'depart_time' => 'required|date_format:Y-m-d H:i:s',
            ]);

            $trip = Trip::where('id', $tripId)
                ->with('car', 'user')
                ->where('user_id', $request->user()->id)
                ->firstOrFail();

            $trip->update([
                'depart_time' => $request->depart_time,
                'current_stage'  => 'pending',
            ]);

            return response()->json($trip, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Trip tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat update waktu keberangkatan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateNotes(Request $request, $tripId)
    {
        try {
            $request->validate([
                'notes' => 'nullable|string|max:1000',
            ]);

            $trip = Trip::where('id', $tripId)
                ->where('user_id', $request->user()->id)
                ->with('car', 'user')
                ->firstOrFail();

            $trip->update([
                'notes' => $request->notes,
            ]);

            return response()->json($trip, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Trip tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat update catatan trip',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateTripCompletion(Request $request, $tripId)
    {
        try {
            $trip = Trip::where('id', $tripId)
                ->where('user_id', $request->user()->id)
                ->with('car', 'user')
                ->firstOrFail();


            $trip->update([
                'current_stage'  => 'completed',
            ]);

            return response()->json($trip, 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Trip tidak ditemukan'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat menyelesaikan trip',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
