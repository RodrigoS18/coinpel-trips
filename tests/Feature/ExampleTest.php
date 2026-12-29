<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\DatabaseTestCase;

class ExampleTest extends DatabaseTestCase
{
    #[Test]
    public function guests_are_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirectToRoute('login');

        $this->assertGuest();
    }

    #[Test]
    public function authenticated_users_are_redirected_to_vehicles(): void
    {
        $user = $this->user();

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirectToRoute('vehicles.index');

        $this->assertAuthenticatedAs($user);
    }
}
