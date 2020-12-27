<?php

namespace Rockapps\RkLaravel\Tests\Http;

use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\HttpTestCase;

class EmailVerificationTest extends HttpTestCase
{
    use RefreshDatabase;

    public function test_activate_user_email()
    {
        /** @var User $user */
        $user = factory(User::class)->create(['verified' => false]);
        $this->assertEquals(false, $user->verified);
        $this->assertNotNull($user->verification_token);
        $response = $this->get("activation/email/{$user->verification_token}");
        $response->assertSuccessful();
        $user = $user->fresh();
        $this->assertEquals(true, $user->verified);
    }

}
