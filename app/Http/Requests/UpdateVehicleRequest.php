<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends StoreVehicleRequest
{
    public function rules(): array
    {
        $vehicle = $this->route('vehicle');

        $rules = parent::rules();

        $rules['name'] = [
            'required',
            'string',
            'max:255',
            Rule::unique('vehicles', 'name')->ignore($vehicle),
        ];

        $rules['license_plate'] = [
            'required',
            'string',
            'max:8',
            Rule::unique('vehicles', 'license_plate')->ignore($vehicle),
        ];

        return $rules;
    }
}
