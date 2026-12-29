<?php

namespace Tests\Feature\Vehicles;

use App\Models\Trip;
use App\Models\Vehicle;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class VehicleTest extends DatabaseTestCase
{
    #[Test]
    public function capacity_cannot_exceed_the_vehicle_limit(): void
    {
        $data = $this->vehicleData();
        $this->actingAs($this->user())->post('/vehicles', ['capacity' => Vehicle::MAX_CAPACITY + 1] + $data)
            ->assertSessionHasErrors('capacity');
        $this->assertDatabaseCount('vehicles', 0);

        $this->post('/vehicles', ['capacity' => Vehicle::MAX_CAPACITY] + $data)->assertSessionHas('success');
        $this->assertDatabaseHas('vehicles', ['capacity' => Vehicle::MAX_CAPACITY]);
    }

    #[Test]
    public function reducing_capacity_cannot_leave_scheduled_passengers_without_a_seat(): void
    {
        $trip = Trip::create($this->tripData());

        $this->actingAs($this->user())->put(route('vehicles.update', $trip->vehicle_id), [
            'capacity' => $trip->passenger_count - 1,
        ] + $this->vehicleData())->assertSessionHasErrors('capacity');

        $this->assertSame(20, $trip->vehicle->capacity);
    }
}
