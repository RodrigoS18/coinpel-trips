<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    public const MAX_PHOTO_SIZE_MB = 4;

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    protected $fillable = [
        'name',
        'birth_date',
        'registration_number',
        'cpf',
        'rg',

        'zip_code',
        'street',
        'address_number',
        'city',
        'state',

        'email',
        'phone',

        'has_driver_license',
        'license_category',
        'license_number',
        'license_expiration_date',
    ];
}
