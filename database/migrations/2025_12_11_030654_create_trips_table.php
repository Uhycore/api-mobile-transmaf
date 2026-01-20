<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            // ID unik untuk setiap perjalanan

            // === Basic trip information ===
            $table->string('name', 100);
            // Nama perjalanan / judul trip

            $table->string('travel_destination', 255);
            // Tujuan perjalanan (lokasi yang dituju)

            $table->string('passenger', 255);
            // Nama penumpang

            // === Time & Location Tracking ===
            $table->dateTime('depart_time')->nullable();
            // Waktu kendaraan berangkat

            $table->string('location_arrived', 255)->nullable();
            // Lokasi ketika kendaraan sampai di tujuan

            $table->string('location_return', 255)->nullable();
            // Lokasi ketika kendaraan kembali ke kantor

            $table->dateTime('arrived_time')->nullable();
            // Waktu tiba di tujuan

            $table->dateTime('return_time')->nullable();
            // Waktu kembali ke kantor

            // === Evidence Photos ===
            $table->string('arrival_photo')->nullable();
            // Foto bukti saat tiba di lokasi tujuan

            $table->string('return_photo')->nullable();
            // Foto bukti saat kembali ke kantor

            // === Workflow stage ===
            $table->enum('current_stage', [
                'pending',          // menunggu keberangkatan
                'departed',         // berangkat dari kantor
                'arrived_destination', // sampai di tujuan
                'arrived_office',   // kembali ke kantor
                'canceled',         // perjalanan dibatalkan
                'completed',        // Perjalanan selesai
            ])->default('pending');
            // Tahapan perjalanan (pakai enum)

            // === Additional info ===
            $table->text('notes')->nullable();
            // Catatan tambahan perjalanan

            // === Foreign keys ===
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // User yang mengajukan perjalanan

            $table->foreignId('car_id')->constrained()->onDelete('cascade');
            // Mobil yang digunakan

            $table->timestamps();
            // created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
        // Menghapus tabel trips
    }
};
