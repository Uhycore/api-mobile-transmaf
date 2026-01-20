<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi mass-assignment
    // (field yang boleh diisi ketika create/update)
    protected $fillable = [
        'name',                 // nama perjalanan
        'travel_destination',   // tujuan perjalanan
        'passenger',            // penumpang
        'depart_time',          // waktu berangkat
        'location_arrived',     // lokasi tiba di tujuan
        'location_return',      // lokasi kembali ke kantor
        'arrived_time',         // waktu tiba di tujuan
        'return_time',          // waktu tiba kembali
        'arrival_photo',        // foto bukti tiba
        'return_photo',         // foto bukti kembali
        'current_stage',        // tahap perjalanan
        'notes',                // catatan tambahan
        'user_id',              // ID user yang mengajukan
        'car_id',               // ID mobil yang dipakai
    ];

    // Casting kolom tanggal ke Carbon (otomatis jadi objek tanggal)
    protected $casts = [
        'depart_time' => 'datetime', // waktu berangkat
        'arrived_time' => 'datetime', // waktu tiba di tujuan
        'return_time' => 'datetime', // waktu kembali
    ];

    // Relasi ke model User
    // Setiap trip dimiliki oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
        // satu trip dimiliki satu user
    }

    // Relasi ke model Car
    // Setiap trip menggunakan satu kendaraan
    public function car()
    {
        return $this->belongsTo(Car::class);
        // satu trip menggunakan satu mobil
    }
}
