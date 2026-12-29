<?php

namespace Tests\Feature\Security;

use App\Models\User;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class UserPrivacyTest extends TestCase
{
    #[Test]
    public function serializing_users_omits_credentials(): void
    {
        $user = new User(['name' => 'Conta', 'password' => Str::random(24)]);
        $user->setRememberToken(Str::random(32));

        foreach ([$user->toArray(), json_decode($user->toJson(), true)] as $fields) {
            $this->assertSame(['name' => 'Conta'], $fields);
        }
    }
}
