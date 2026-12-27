<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->date('birth_date');
            $table->string('registration_number')->unique();
            $table->string('cpf', 11)->unique();
            $table->string('rg');

            $table->string('zip_code', 8);
            $table->string('street');
            $table->string('address_number');
            $table->string('city');
            $table->string('state', 2);

            $table->string('email');
            $table->string('phone');

            $table->boolean('has_driver_license')->default(false);
            $table->string('license_category')->nullable();
            $table->string('license_number')->nullable()->unique();
            $table->date('license_expiration_date')->nullable();

            $table->string('profile_photo_path')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
