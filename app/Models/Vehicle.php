<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'name', 
        'license_plate', 
        'model', 
        'chassis', 
        'capacity',
        'vehicle_type',
        'seat_type', 
        'year', 
        'has_internet', 
        'has_air_conditioning', 
        'has_toilet', 
        'has_power_outlet',
        'has_heating',
        'has_fridge',
        'has_video',
    ];
}
