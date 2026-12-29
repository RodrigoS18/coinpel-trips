<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateVehicleRequest extends StoreVehicleRequest
{
    public function rules(): array
    {
        $vehicle = $this->route('vehicle');

        $rules = parent::rules();

        // Um valor legado pode ser mantido no próprio veículo.
        $rules['seat_type'] = ['required', 'string', 'max:255', Rule::in([...Vehicle::SEAT_TYPES, $vehicle->seat_type])];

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

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $vehicle = $this->route('vehicle');

                $hasConflict = $vehicle->trips()
                    ->ongoingOrUpcoming()
                    ->where('passenger_count', '>', $this->integer('capacity'))
                    ->exists();

                if ($hasConflict) {
                    $validator->errors()->add(
                        'capacity',
                        'Existem viagens com mais passageiros do que a capacidade informada.'
                    );
                }
            },
        ];
    }
}
