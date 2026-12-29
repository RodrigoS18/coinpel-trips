<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    public const AMENITIES = [
        'has_internet' => 'Internet',
        'has_air_conditioning' => 'Ar-condicionado',
        'has_toilet' => 'Banheiro',
        'has_power_outlet' => 'Tomadas',
        'has_heating' => 'Aquecimento',
        'has_fridge' => 'Frigobar',
        'has_video' => 'Vídeo',
    ];

    public const MAX_CAPACITY = 100;

    public const SEAT_TYPES = ['Convencional', 'Semi-Leito'];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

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
