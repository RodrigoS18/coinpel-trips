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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('license_plate')->unique();
            $table->string('model');
            $table->string('chassis');
            $table->integer('capacity');
            $table->string('vehicle_type');
            $table->string('seat_type');
            $table->integer('year');
            $table->boolean('has_internet')->default(false);
            $table->boolean('has_air_conditioning')->default(false);
            $table->boolean('has_toilet')->default(false);
            $table->boolean('has_power_outlet')->default(false);
            $table->boolean('has_heating')->default(false);
            $table->boolean('has_fridge')->default(false);
            $table->boolean('has_video')->default(false);
            $table->timestamps();
        });

        DB::statement('
            ALTER TABLE vehicles
            ADD CONSTRAINT vehicles_capacity_positive
            CHECK (capacity > 0)
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
