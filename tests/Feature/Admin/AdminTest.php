<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class AdminTest extends DatabaseTestCase
{
    public static function deniedActions(): array
    {
        return [
            'edit another user' => ['PUT', '', false],
            'delete another user' => ['DELETE', '', false],
            'promote another user' => ['PATCH', '/promote', false],
            'demote a superadmin' => ['PATCH', '/demote', true],
            'reset another password' => ['PATCH', '/reset-password', false],
        ];
    }

    #[Test]
    #[DataProvider('deniedActions')]
    public function ordinary_users_cannot_manage_other_accounts(string $method, string $suffix, bool $super): void
    {
        $current = Str::random(24);
        $new = Str::random(24);
        $actor = $this->user(attributes: ['password' => $current]);
        $target = $this->user($super)->refresh();

        $this->actingAs($actor)->call($method, "/admins/{$target->id}$suffix", [
            'name' => 'Outro nome',
            'email' => 'other@example.com',
            'current_password' => $current,
            'password' => $new,
            'password_confirmation' => $new,
        ])->assertForbidden();

        $this->assertSame($target->getRawOriginal(), $target->fresh()->getAttributes());
    }

    #[Test]
    public function creating_an_account_never_grants_elevated_access(): void
    {
        $password = Str::random(24);
        $this->actingAs($this->user(true))->post('/admins', [
            'name' => 'Nova conta',
            'email' => 'new@example.com',
            'password' => $password,
            'is_super_admin' => true,
            'must_change_password' => false,
        ])->assertRedirectToRoute('admins.index');

        $created = User::where('email', 'new@example.com')->sole();
        $this->assertTrue($created->must_change_password);
        $this->assertFalse($created->is_super_admin);
        $this->assertNotSame($password, $created->password);
        $this->assertTrue(Hash::check($password, $created->password));
    }

    #[Test]
    public function profile_updates_only_change_name_and_email(): void
    {
        $user = $this->user();
        $protected = ['is_super_admin', 'must_change_password', 'password', 'email_verified_at'];
        $before = $user->only($protected);

        $this->actingAs($user)->put(route('admins.update', $user), [
            'name' => 'Conta editada',
            'email' => 'updated@example.com',
            'is_super_admin' => true,
            'must_change_password' => true,
            'password' => Str::random(24),
            'email_verified_at' => null,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'updated@example.com', 'name' => 'Conta editada']);
        $this->assertEquals($before, $user->refresh()->only($protected));
    }

    #[Test]
    public function an_administrative_reset_requires_another_change_on_next_login(): void
    {
        $current = Str::random(24);
        $new = Str::random(24);
        $actor = $this->user(true, ['password' => $current]);
        $target = $this->user();

        $this->actingAs($actor)->patch(route('admins.reset-password', $target), [
            'current_password' => $current,
            'password' => $new,
            'password_confirmation' => $new,
        ])->assertRedirectToRoute('admins.index')->assertSessionHas('success');

        $this->assertTrue(Hash::check($new, $target->refresh()->password));
        $this->assertTrue($target->must_change_password);
        $this->assertFalse($target->is_super_admin);
        $this->assertAuthenticatedAs($actor);
    }
}
