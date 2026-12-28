<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('status')->default('scheduled');
            $table->string('trip_type');

            $table->string('origin');
            $table->string('destination');
            $table->dateTime('departure_at');
            $table->dateTime('arrival_at');

            $table->decimal('ticket_price', 10, 2);
            $table->integer('passenger_count')->default(0);

            $table->foreignId('vehicle_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('driver_id')
                ->constrained()
                ->restrictOnDelete();

            $table->timestamps();
        });

        DB::statement('
        ALTER TABLE trips
        ADD CONSTRAINT trips_ticket_price_check
        CHECK (ticket_price >= 0)
    ');

        DB::statement('
        ALTER TABLE trips
        ADD CONSTRAINT trips_passenger_count_check
        CHECK (passenger_count >= 0)
    ');

        DB::statement('
        ALTER TABLE trips
        ADD CONSTRAINT trips_dates_check
        CHECK (arrival_at > departure_at)
    ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
