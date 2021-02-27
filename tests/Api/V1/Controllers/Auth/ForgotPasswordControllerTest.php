<?php

namespace App\Functional\Api\V1\Controllers\Auth;

use App\Models\User;
use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class ForgotPasswordControllerTest extends TestCase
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

    # TODO: Não foi possivel testar, acho que por causa do envio do email
//    public function testForgotPasswordRecoverySuccessfully()
//    {
//        $this->post('v1/auth/recovery', [
//            'email' => 'test@email.com'
//        ])->assertJson([
//            'status' => 'ok'
//        ])->isOk();
//    }

    public function testForgotPasswordRecoveryReturnsUserNotFoundError()
    {
        $response = $this->post('v1/auth/recovery', [
            'email' => 'unknown@email.com',
        ])->assertJsonStructure([
            'error',
        ])->assertStatus(422);
    }

    public function testForgotPasswordRecoveryReturnsValidationErrors()
    {
        $this->post('v1/auth/recovery', [
            'email' => 'i am not an email',
        ])->assertJsonStructure([
            'error',
        ])->assertStatus(422);
    }
}
