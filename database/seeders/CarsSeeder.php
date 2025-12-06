<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CarsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cars')->insert([
            [
                'nup' => 'NUP-001',
                'name' => 'Toyota Avanza',
                'plate_number' => 'L 1234 AB',
                'image_url' => 'cars/avanza.jpg',
                'status' => 'available',
                'description' => 'Mobil operasional harian untuk kegiatan dinas.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nup' => 'NUP-002',
                'name' => 'Toyota Innova',
                'plate_number' => 'L 5678 CD',
                'image_url' => 'cars/innova.jpg',
                'status' => 'available',
                'description' => 'Mobil untuk perjalanan luar kota.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nup' => 'NUP-003',
                'name' => 'Mitsubishi Pajero Sport',
                'plate_number' => 'L 9012 EF',
                'image_url' => null,
                'status' => 'maintenance',
                'description' => 'Sedang perawatan di bengkel.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nup' => null,
                'name' => 'Toyota Hilux',
                'plate_number' => 'L 3456 GH',
                'image_url' => 'cars/hilux.jpg',
                'status' => 'available',
                'description' => 'Mobil operasional lapangan.',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
