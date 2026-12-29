<?php

namespace Tests\Feature\Api;

use App\Models\Trip;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class TripApiTest extends DatabaseTestCase
{
    #[Test]
    public function the_public_collection_only_exposes_trip_and_vehicle_details(): void
    {
        $this->travelTo(Carbon::parse('2030-05-01 09:00'));
        $trip = Trip::create($this->tripData());

        $this->getJson('/api/trips')->assertOk()->assertExactJson(['data' => [[
            'id' => $trip->id,
            'name' => 'Viagem de teste',
            'status' => 'scheduled',
            'trip_type' => $trip->trip_type,
            'origin' => 'Origem',
            'destination' => 'Destino',
            'departure_at' => '2030-05-02T10:00:00-03:00',
            'arrival_at' => '2030-05-02T12:00:00-03:00',
            'ticket_price' => '25.50',
            'passenger_count' => 20,
            'vehicle' => ['name' => 'Veículo 1', 'capacity' => 20],
        ]]]);
    }
}
