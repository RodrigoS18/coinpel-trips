<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class UserPhotoTest extends DatabaseTestCase
{
    #[Test]
    public function a_user_can_replace_preserve_and_remove_their_private_photo(): void
    {
        $disk = Storage::fake('local');
        $user = $this->user();
        $url = route('admins.update', $user);
        $data = $user->only(['name', 'email']);

        $this->actingAs($user)->put($url, $data + ['profile_photo' => UploadedFile::fake()->image('first.jpg')])
            ->assertSessionHas('success');
        $first = $user->refresh()->profile_photo_path;
        $disk->assertExists($first);

        $this->put($url, $data)->assertSessionHas('success');
        $this->assertSame($first, $user->refresh()->profile_photo_path);

        $this->put($url, $data + ['profile_photo' => UploadedFile::fake()->image('second.png')])
            ->assertSessionHas('success');
        $second = $user->refresh()->profile_photo_path;
        $disk->assertMissing($first);
        $disk->assertExists($second);

        $photo = route('admins.photo', $user);
        $response = $this->get($photo)->assertOk();
        $this->assertTrue($response->headers->hasCacheControlDirective('no-store'));
        $this->assertTrue($response->headers->hasCacheControlDirective('private'));
        $this->assertSame($disk->get($second), $response->streamedContent());

        $this->put($url, $data + ['remove_photo' => '1'])->assertSessionHas('success');
        $this->assertNull($user->refresh()->profile_photo_path);
        $disk->assertMissing($second);
        $this->get($photo)->assertNotFound();
        $this->post(route('logout'));
        $this->get($photo)->assertRedirectToRoute('login');
    }

    #[Test]
    public function photo_upload_obeys_account_permissions_and_file_validation(): void
    {
        $disk = Storage::fake('local');
        $actor = $this->user();
        $target = $this->user();
        $edit = route('admins.update', $target);
        $data = $target->only(['name', 'email']);

        $this->actingAs($actor)->put($edit, $data + ['profile_photo' => UploadedFile::fake()->image('photo.jpg')])
            ->assertForbidden();
        $this->actingAs($target)->put($edit, $data + ['profile_photo' => UploadedFile::fake()->create('document.pdf')])
            ->assertSessionHasErrors('profile_photo');
        $large = UploadedFile::fake()->image('large.png')->size(User::MAX_PHOTO_SIZE_MB * 1024 + 1);
        $this->put($edit, $data + ['profile_photo' => $large])->assertSessionHasErrors('profile_photo');
        $this->put($edit, $data + ['profile_photo' => UploadedFile::fake()->image('photo.png'), 'remove_photo' => '1'])
            ->assertSessionHasErrors('profile_photo');
        $this->assertNull($target->refresh()->profile_photo_path);
        $this->assertSame([], $disk->allFiles());
    }

    #[Test]
    public function creating_and_deleting_an_account_manages_its_photo(): void
    {
        $disk = Storage::fake('local');
        $this->actingAs($this->user(true))->post(route('admins.store'), [
            'name' => 'Conta com foto',
            'email' => 'photo@example.com',
            'password' => Str::random(24),
            'profile_photo' => UploadedFile::fake()->image('portrait.jpg'),
            'profile_photo_path' => 'injected.jpg',
        ])->assertSessionHas('success');

        $user = User::whereEmail('photo@example.com')->sole();
        $path = $user->profile_photo_path;
        $this->assertStringStartsWith('users/', $path);
        $disk->assertExists($path);
        $this->assertArrayNotHasKey('profile_photo_path', $user->toArray());

        $this->delete(route('admins.destroy', $user))->assertSessionHas('success');
        $this->assertModelMissing($user);
        $disk->assertMissing($path);
    }

    #[Test]
    public function a_failed_update_cleans_up_the_new_photo_and_preserves_the_old_one(): void
    {
        $disk = Storage::fake('local');
        $user = $this->user();
        $first = UploadedFile::fake()->image('first.jpg')->store('users', 'local');
        $user->forceFill(['profile_photo_path' => $first])->save();
        User::updating(fn () => false);

        $this->actingAs($user)->put(route('admins.update', $user), [
            ...$user->only(['name', 'email']),
            'profile_photo' => UploadedFile::fake()->image('new.jpg'),
        ])->assertSessionHas('error');

        $this->assertSame($first, $user->refresh()->profile_photo_path);
        $this->assertSame([$first], $disk->allFiles());
    }
}
