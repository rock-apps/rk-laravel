<?php

namespace App\Functional\Api\V1\Controllers\Auth;

use App\Models\User;
use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class UserMeControllerTest extends TestCase
{
    use DatabaseMigrations;

    public function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $user = new User([
            'name' => 'Test',
            'email' => 'test@email.com',
            'password' => '123456',
        ]);

        $user->save();
    }

    public function testMe()
    {
        $response = $this->post('v1/auth/login', [
            'email' => 'test@email.com',
            'password' => '123456',
        ]);

        $response->assertStatus(200);

        $responseJSON = json_decode($response->getContent(), true);
        $token = $responseJSON['token'];

        $this->get('v1/auth/me', [
            'Authorization' => 'Bearer ' . $token,
        ])->assertJson([
            'data' => [
                'name' => 'Test',
                'email' => 'test@email.com',
            ],
        ])->isOk();
    }
}
