<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->currentStatus(),
            'trip_type' => $this->trip_type,

            'origin' => $this->origin,
            'destination' => $this->destination,
            'departure_at' => $this->departure_at->toIso8601String(),
            'arrival_at' => $this->arrival_at->toIso8601String(),

            'ticket_price' => $this->ticket_price,
            'passenger_count' => $this->passenger_count,

            'vehicle' => $this->whenLoaded('vehicle', function () {
                return [
                    'name' => $this->vehicle->name,
                    'capacity' => $this->vehicle->capacity,
                ];
            }),
        ];
    }
}
