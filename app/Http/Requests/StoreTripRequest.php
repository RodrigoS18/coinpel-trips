<?php

namespace App\Http\Requests;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreTripRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Identificação da viagem
            'name' => ['required', 'string', 'max:255'],
            'trip_type' => ['required', 'string', Rule::in(Trip::TYPES)],

            // Itinerário
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'departure_at' => ['required', 'date'],
            'arrival_at' => ['required', 'date', 'after:departure_at'],

            // Passagens
            'ticket_price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:99999999.99',
            ],

            'passenger_count' => ['required', 'integer', 'min:0'],

            // Relacionamentos
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $this->validateVehicle($validator);
                $this->validateDriver($validator);
            },
        ];
    }

    private function validateVehicle(Validator $validator): void
    {
        $vehicle = Vehicle::find($this->vehicle_id);

        if (! $vehicle) {
            $validator->errors()->add(
                'vehicle_id',
                'O veículo selecionado não existe.'
            );

            return;
        }

        if ($this->passenger_count > $vehicle->capacity) {
            $validator->errors()->add(
                'passenger_count',
                "O veículo possui capacidade para apenas {$vehicle->capacity} passageiros."
            );
        }

        if ($this->hasScheduleConflict($vehicle->trips())) {
            $validator->errors()->add(
                'vehicle_id',
                'O veículo já possui uma viagem neste período.'
            );
        }
    }

    private function validateDriver(Validator $validator): void
    {
        $driver = Driver::find($this->driver_id);

        if (! $driver) {
            $validator->errors()->add(
                'driver_id',
                'O motorista selecionado não existe.'
            );

            return;
        }

        if (! $driver->has_driver_license) {
            $validator->errors()->add(
                'driver_id',
                'O motorista selecionado não possui CNH.'
            );

            return;
        }

        $arrivalDate = $this->date('arrival_at')->format('Y-m-d');

        // CNH valida durante a viagem.
        if (! $driver->license_expiration_date || $driver->license_expiration_date < $arrivalDate) {
            $validator->errors()->add(
                'driver_id',
                'O motorista deve possuir CNH válida até a chegada da viagem.'
            );
        }

        if ($this->hasScheduleConflict($driver->trips())) {
            $validator->errors()->add(
                'driver_id',
                'O motorista já possui uma viagem neste período.'
            );
        }
    }

    private function hasScheduleConflict(HasMany $trips): bool
    {
        $currentTrip = $this->route('trip');

        // Durante a edição, ignora a própria viagem.
        if ($currentTrip instanceof Trip) {
            $trips->whereKeyNot($currentTrip->id);
        }

        return $trips
            ->where('status', '!=', Trip::STATUS_CANCELLED)
            ->where('departure_at', '<', $this->arrival_at)
            ->where('arrival_at', '>', $this->departure_at)
            ->exists();
    }
}
