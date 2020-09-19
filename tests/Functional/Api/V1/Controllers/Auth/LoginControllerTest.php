<?php

namespace Rockapps\RkLaravel\Tests\Functional\Api\V1\Controllers\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class LoginControllerTest extends UnitTestCase
{
    use RefreshDatabase;

    public function setUp() : void
    {
        parent::setUp();

        $user = new User([
            'name' => 'Testa',
            'email' => 'test@email.com',
            'password' => '123456'
        ]);

        $user->save();
    }

    public function testLoginSuccessfully()
    {
        $response = $this->post('v1/auth/login', [
            'email' => 'test@email.com',
            'password' => '123456'
        ]);

        $json = $response->decodeResponseJson();

        $response->assertJson([
            'status' => 'ok'
        ])->assertJsonStructure([
            'status',
            'token',
            'expires_in'
        ])->isOk();
    }

    public function testLoginSuspendedError()
    {
        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => '123456',
            'suspended' => User::SUSPENDED_USER
        ];

        $user = new User($data);
        $user->save();

        $request = $this->post('v1/auth/login', [
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $json = $request->decodeResponseJson();
        $request->assertStatus(403);
    }

    public function testLoginWithReturnsWrongCredentialsError()
    {
        $this->post('v1/auth/login', [
            'email' => 'unknown@email.com',
            'password' => '123456'
        ])->assertJsonStructure([
            'error'
        ])->assertStatus(403);
    }

    public function testLoginWithReturnsValidationError()
    {
        $this->post('v1/auth/login', [
            'email' => 'test@email.com'
        ])->assertJsonStructure([
            'error'
        ])->assertStatus(422);
    }
}
