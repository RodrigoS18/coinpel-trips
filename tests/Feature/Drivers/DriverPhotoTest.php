<?php

namespace Tests\Feature\Drivers;

use App\Models\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class DriverPhotoTest extends DatabaseTestCase
{
    #[Test]
    public function private_photos_require_login_and_must_not_be_cached(): void
    {
        $disk = Storage::fake('local');
        $driver = Driver::create($this->driverData());
        $driver->profile_photo_path = UploadedFile::fake()->image('foto.jpg')->store('drivers', 'local');
        $driver->save();
        $url = route('drivers.photo', $driver);

        $this->get($url)->assertRedirectToRoute('login');
        $response = $this->actingAs($this->user())->get($url)->assertOk();

        $this->assertTrue($response->headers->hasCacheControlDirective('private'));
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertSame($disk->get($driver->profile_photo_path), $response->streamedContent());
    }

    #[Test]
    public function replacing_a_photo_removes_the_previous_file(): void
    {
        $disk = Storage::fake('local');
        $this->actingAs($this->user())->post('/drivers', [
            ...$this->driverData(),
            'profile_photo' => UploadedFile::fake()->image('primeira.jpg'),
        ])->assertSessionHas('success');
        $driver = Driver::sole();
        $old = $driver->profile_photo_path;
        $disk->assertExists($old);

        $this->put(route('drivers.update', $driver), [
            ...$this->driverData(),
            'profile_photo' => UploadedFile::fake()->image('segunda.png'),
        ])->assertSessionHas('success');

        $disk->assertMissing($old);
        $disk->assertExists($driver->refresh()->profile_photo_path);
    }
}
