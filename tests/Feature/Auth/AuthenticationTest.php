<?php

namespace Tests\Feature\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class AuthenticationTest extends DatabaseTestCase
{
    #[Test]
    public function login_renews_the_session_and_logout_revokes_access(): void
    {
        $password = Str::random(24);
        $user = $this->user(attributes: ['password' => $password]);
        $this->get('/login')->assertOk();
        $before = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => $password])
            ->assertRedirectToRoute('vehicles.index');

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($before, session()->getId());
        $this->post('/logout')->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->get('/vehicles')->assertRedirectToRoute('login');
    }

    #[Test]
    public function five_failed_logins_block_even_valid_credentials_for_one_minute(): void
    {
        $this->freezeTime();
        $password = Str::random(24);
        $user = $this->user(attributes: ['password' => $password]);
        $credentials = ['email' => $user->email, 'password' => $password];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['password' => Str::random(24)] + $credentials)
                ->assertSessionHasErrors(['email' => 'E-mail ou senha incorretos.']);
        }

        $this->post('/login', $credentials)
            ->assertSessionHasErrors(['email' => 'Muitas tentativas de login. Tente novamente em 60 segundos.']);
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/login', $credentials)->assertRedirectToRoute('vehicles.index');
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function a_required_password_change_blocks_internal_access_until_completed(): void
    {
        $current = Str::random(24);
        $new = Str::random(24);
        $user = $this->user(attributes: ['password' => $current, 'must_change_password' => true]);
        $this->actingAs($user)->get('/admins')->assertRedirectToRoute('password.edit');

        $this->put('/change-password', [
            'current_password' => $current,
            'password' => $new,
            'password_confirmation' => $new,
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertFalse($user->refresh()->must_change_password);
        $this->assertTrue(Hash::check($new, $user->password));
        $this->get('/admins')->assertOk();
    }

    #[Test]
    public function password_changes_and_resets_share_the_same_limit_per_actor(): void
    {
        $this->freezeTime();
        $current = Str::random(24);
        $new = Str::random(24);
        $actor = $this->user(true, ['password' => $current]);
        $target = $this->user();
        $reset = route('admins.reset-password', $target);
        $payload = ['current_password' => $current, 'password' => $new, 'password_confirmation' => $new];
        $this->actingAs($actor)->from('/change-password');

        for ($i = 0; $i < 5; $i++) {
            $invalid = ['current_password' => Str::random(24)] + $payload;
            $response = $i % 2 === 0 ? $this->put('/change-password', $invalid) : $this->patch($reset, $invalid);
            $response->assertSessionHasErrors(['current_password' => 'A senha atual está incorreta.']);
        }

        $this->patch($reset, $payload)->assertRedirect('/change-password')
            ->assertSessionHasErrors(['current_password' => 'Muitas tentativas. Aguarde um minuto e tente novamente.']);
        $this->assertSame($target->password, $target->fresh()->password);

        $this->travel(61)->seconds();
        $this->patch($reset, $payload)->assertSessionHas('success');
        $this->assertTrue(Hash::check($new, $target->fresh()->password));
    }
}
