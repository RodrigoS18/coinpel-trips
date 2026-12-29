<?php

namespace Tests\Feature\Trips;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Vehicle;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class TripTest extends DatabaseTestCase
{
    #[Test]
    public function passenger_count_must_fit_the_vehicle(): void
    {
        $data = $this->tripData();

        $this->actingAs($this->user())->post('/trips', ['passenger_count' => 21] + $data)
            ->assertSessionHasErrors('passenger_count');

        $this->assertDatabaseCount('trips', 0);
    }

    public static function sharedResources(): array
    {
        return [['vehicle_id'], ['driver_id']];
    }

    #[Test]
    #[DataProvider('sharedResources')]
    public function overlapping_trips_cannot_share_a_resource(string $shared): void
    {
        $data = $this->tripData();
        Trip::create($data);
        if ($shared === 'vehicle_id') {
            $data['driver_id'] = Driver::create($this->driverData(2))->id;
        } else {
            $data['vehicle_id'] = Vehicle::create($this->vehicleData(2))->id;
        }

        $this->actingAs($this->user())->post('/trips', $data)
            ->assertOnlyInvalid([$shared]);

        $this->assertDatabaseCount('trips', 1);
    }

    #[Test]
    public function the_license_must_cover_the_arrival_date(): void
    {
        $this->travelTo(today()->setHour(10));
        $data = $this->tripData();
        Driver::findOrFail($data['driver_id'])->update(['license_expiration_date' => today()->toDateString()]);
        $data['departure_at'] = today()->setHour(23)->toDateTimeString();

        $this->actingAs($this->user())->post('/trips', $data)->assertSessionHasErrors('driver_id');

        $this->assertDatabaseCount('trips', 0);
    }

    #[Test]
    public function cancellation_keeps_the_record_and_releases_its_time_slot(): void
    {
        $data = $this->tripData();
        $trip = Trip::create($data);

        $this->actingAs($this->user())->patch(route('trips.cancel', $trip))->assertSessionHas('success');
        $this->assertDatabaseHas('trips', ['id' => $trip->id, 'status' => Trip::STATUS_CANCELLED]);

        $this->post('/trips', $data)->assertSessionHas('success');
        $this->assertDatabaseCount('trips', 2);
    }

    #[Test]
    public function only_scheduled_trips_can_be_deleted(): void
    {
        $trip = Trip::create($this->tripData());
        $this->travelTo($trip->departure_at);

        $this->actingAs($this->user())->delete(route('trips.destroy', $trip))
            ->assertSessionHas('error', 'Somente viagens agendadas podem ser excluídas.');

        $this->assertModelExists($trip);
    }
}
