<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'cars';

    protected $fillable = [
        'nup',
        'name',
        'plate_number',
        'image_url',
        'status',
        'description',
    ];
}
