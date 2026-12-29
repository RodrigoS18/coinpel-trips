<?php

namespace Tests\Feature\Vehicles;

use App\Models\Vehicle;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class SeatTypeTest extends DatabaseTestCase
{
    #[Test]
    public function new_vehicles_require_a_supported_seat_type(): void
    {
        $data = $this->vehicleData();
        $this->actingAs($this->user())->post(route('vehicles.store'), ['seat_type' => 'Inválido'] + $data)
            ->assertSessionHasErrors('seat_type');
        $this->assertDatabaseCount('vehicles', 0);

        $this->post(route('vehicles.store'), ['seat_type' => 'Semi-Leito'] + $data)->assertSessionHas('success');
        $this->assertDatabaseHas('vehicles', ['seat_type' => 'Semi-Leito']);
    }

    #[Test]
    public function an_old_seat_type_can_be_kept_only_on_its_original_vehicle(): void
    {
        $data = ['seat_type' => 'Modelo antigo'] + $this->vehicleData();
        $vehicle = Vehicle::create($data);
        $other = Vehicle::create($this->vehicleData(2));
        $this->actingAs($this->user())->put(route('vehicles.update', $vehicle), $data)
            ->assertSessionHas('success');
        $this->put(route('vehicles.update', $other), ['seat_type' => $vehicle->seat_type] + $this->vehicleData(2))
            ->assertSessionHasErrors('seat_type');
        $this->assertSame('Convencional', $other->refresh()->seat_type);
    }
}
