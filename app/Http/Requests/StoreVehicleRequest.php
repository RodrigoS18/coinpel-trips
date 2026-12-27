<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', 'unique:vehicles,name'],
            'license_plate' => ['required', 'string', 'max:8', 'unique:vehicles,license_plate'],
            'model' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:' . Vehicle::MAX_CAPACITY],
            'chassis' => ['required', 'string', 'max:255'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'seat_type' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'digits:4'],
        ];

        foreach (array_keys(Vehicle::AMENITIES) as $amenity) {
            $rules[$amenity] = ['required', 'boolean'];
        }

        return $rules;
    }
}
