<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Trip;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        // Data contoh awal untuk testing aplikasi
        $trips = [
            [
                'name' => 'Business Meeting Surabaya',
                'travel_destination' => 'Surabaya City Center',
                'passenger' => 'John Doe',
                'depart_time' => '2025-01-15 08:00:00',
                'location_arrived' => null,
                'location_return' => null,
                'arrived_time' => null,
                'return_time' => null,
                'arrival_photo' => null,
                'return_photo' => null,
                'current_stage' => 'pending',  // tahap awal perjalanan
                'notes' => null,
                'user_id' => 3,                // contoh user id
                'car_id' => 1,                 // contoh car id
            ],
            [
                'name' => 'Inspection Trip Gresik',
                'travel_destination' => 'Gresik Industrial Area',
                'passenger' => 'Michael Tan',
                'depart_time' => '2025-01-18 09:30:00',
                'location_arrived' => null,
                'location_return' => null,
                'arrived_time' => null,
                'return_time' => null,
                'arrival_photo' => null,
                'return_photo' => null,
                'current_stage' => 'pending',
                'notes' => null,
                'user_id' => 4,                // contoh user id kedua
                'car_id' => 2,
            ],
        ];

        foreach ($trips as $trip) {
            Trip::create($trip);
        }
    }
}
