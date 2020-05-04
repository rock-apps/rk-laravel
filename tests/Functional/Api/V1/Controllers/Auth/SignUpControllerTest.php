<?php

namespace App\Functional\Api\V1\Controllers\Auth;

use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use RoleTableSeeder;

class SignUpControllerTest extends TestCase
{
    use DatabaseMigrations;

    public function testSignUpSuccessfully()
    {
        (new RoleTableSeeder)->run();

        $this->post('v1/auth/signup/cliente', [
            'name' => 'Test User',
            'email' => 'test@email.com',
            'password' => '123456'
        ])->assertJson([
            'status' => 'ok'
        ])->assertStatus(201);
    }

//    public function testSignUpSuccessfullyWithTokenRelease()
//    {
//        Config::set('boilerplate.sign_up.release_token', true);
//
//        $this->post('v1/auth/signup', [
//            'name' => 'Test User',
//            'email' => 'test@email.com',
//            'password' => '123456'
//        ])->assertJsonStructure([
//            'status', 'token'
//        ])->assertJson([
//            'status' => 'ok'
//        ])->assertStatus(201);
//    }

    public function testSignUpReturnsValidationError()
    {
        $this->post('v1/auth/signup/cliente', [
            'name' => 'Test User',
            'email' => 'test@email.com'
        ])->assertJsonStructure([
            'error'
        ])->assertStatus(422);
    }
}
