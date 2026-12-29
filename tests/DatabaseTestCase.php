<?php

namespace Tests;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

abstract class DatabaseTestCase extends TestCase
{
    use RefreshDatabase;

    // O Laravel chama este método antes de preparar as migrations do RefreshDatabase.
    protected function beforeRefreshingDatabase(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertFalse(app()->configurationIsCached());
        $this->assertSame('array', config('session.driver'));
        $this->assertSame('array', config('cache.default'));
        $this->assertSame('sync', config('queue.default'));

        if (config('database.default') === 'sqlite') {
            $this->assertEmpty(config('database.connections.sqlite.url'));
            $this->assertSame(':memory:', config('database.connections.sqlite.database'));
            $this->assertSame('sqlite', DB::connection()->getDriverName());
            $this->assertSame('', DB::selectOne('PRAGMA database_list')->file);

            return;
        }

        $this->assertSame('pgsql', config('database.default'));
        $connection = config('database.connections.pgsql');
        $this->assertEmpty($connection['url']);
        $this->assertSame('127.0.0.1', $connection['host']);
        $this->assertMatchesRegularExpression('/^coinpel_test_[a-z0-9_]+$/', $connection['database']);

        // Além do nome, confirme a pasta do servidor temporário na conexão real.
        $directory = getenv('COINPEL_TEST_DIR');
        $this->assertNotEmpty($directory, 'Informe o diretório de dados do PostgreSQL descartável.');
        $this->assertDirectoryExists($directory);
        $server = DB::selectOne("SELECT current_database() AS db, current_setting('data_directory') AS dir");
        $this->assertSame($connection['database'], $server->db);
        $this->assertSame(realpath($directory), realpath($server->dir));
    }

    protected function user(bool $super = false, array $attributes = []): User
    {
        return User::factory()->create([
            'name' => 'Conta de teste',
            'email' => Str::uuid().'@example.com',
            'is_super_admin' => $super,
            'must_change_password' => false,
            ...$attributes,
        ]);
    }

    protected function vehicleData(int $number = 1): array
    {
        return [
            'name' => "Veículo $number",
            'license_plate' => "TST000$number",
            'model' => 'Modelo',
            'capacity' => 20,
            'chassis' => "Chassi $number",
            'vehicle_type' => 'Ônibus',
            'seat_type' => 'Convencional',
            'year' => 2025,
            ...array_fill_keys(array_keys(Vehicle::AMENITIES), false),
        ];
    }

    protected function driverData(int $number = 1): array
    {
        return [
            'name' => "Motorista $number",
            'birth_date' => '1990-01-01',
            'registration_number' => "REG$number",
            'cpf' => str_pad((string) $number, 11, '0', STR_PAD_LEFT),
            'rg' => "RG$number",
            'zip_code' => '00000000',
            'street' => 'Rua de Teste',
            'address_number' => '1',
            'city' => 'Cidade',
            'state' => 'RS',
            'email' => "driver$number@example.com",
            'phone' => '00000000000',
            'has_driver_license' => true,
            'license_category' => 'D',
            'license_number' => "CNH$number",
            'license_expiration_date' => now()->addYear()->toDateString(),
        ];
    }

    protected function tripData(): array
    {
        return [
            'name' => 'Viagem de teste',
            'trip_type' => Trip::TYPES[0],
            'origin' => 'Origem',
            'destination' => 'Destino',
            'departure_at' => today()->addDay()->setHour(10)->toDateTimeString(),
            'arrival_at' => today()->addDay()->setHour(12)->toDateTimeString(),
            'ticket_price' => '25.50',
            'passenger_count' => 20,
            'vehicle_id' => Vehicle::create($this->vehicleData())->id,
            'driver_id' => Driver::create($this->driverData())->id,
        ];
    }
}
