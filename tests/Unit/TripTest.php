<?php

namespace Tests\Unit;

use App\Models\Trip;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class TripTest extends TestCase
{
    #[Test]
    public function cancelled_trip_returns_cancelled_status(): void
    {
        $trip = new Trip;
        $trip->status = Trip::STATUS_CANCELLED;

        $actualStatus = $trip->currentStatus();

        $this->assertSame(Trip::STATUS_CANCELLED, $actualStatus);
    }

    #[Test]
    public function future_trip_returns_scheduled_status(): void
    {
        $trip = new Trip;

        $trip->setDateFormat('Y-m-d H:i:s');

        $trip->departure_at = now()->addDay();
        $trip->arrival_at = now()->addDays(2);
        $trip->status = Trip::STATUS_SCHEDULED;

        $actualStatus = $trip->currentStatus();

        $this->assertSame(Trip::STATUS_SCHEDULED, $actualStatus);
    }

    #[Test]
    public function ongoing_trip_returns_in_progress_status(): void
    {
        $trip = new Trip;

        $trip->setDateFormat('Y-m-d H:i:s');

        $trip->departure_at = now()->subHours(2);
        $trip->arrival_at = now()->addHours(2);
        $trip->status = Trip::STATUS_SCHEDULED;

        $actualStatus = $trip->currentStatus();

        $this->assertSame(Trip::STATUS_IN_PROGRESS, $actualStatus);
    }

    #[Test]
    public function past_trip_returns_completed_status(): void
    {
        $trip = new Trip;

        $trip->setDateFormat('Y-m-d H:i:s');

        $trip->departure_at = now()->subDays(2);
        $trip->arrival_at = now()->subDay();
        $trip->status = Trip::STATUS_SCHEDULED;

        $actualStatus = $trip->currentStatus();

        $this->assertSame(Trip::STATUS_COMPLETED, $actualStatus);
    }
}
