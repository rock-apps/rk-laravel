<?php

namespace App\Functional\Api\V1\Controllers\User;

use App\Models\User;
use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class UserControllerTest extends TestCase
{
    use DatabaseMigrations;

    /** @var User */
    public $user;

    public function setUp(): void
    {
        parent::setUp();

        $this->user = new User([
            'name' => 'Test',
            'email' => 'test@email.com',
            'password' => '123456'
        ]);

        $this->user->save();
    }

    /**
     * @test
     *
     * Test: PUT /api/user.
     */
    public function testUpdateUser()
    {
        $user = factory(\Rockapps\RkLaravel\Models\User::class)->create();

        $data = [
            'name' => 'User Teste',
            'email' => 'user@emailupdate.com',
            'birth_date' => '2016-01-01 00:00:00',
            'document' => '12312312300',
            'address_street' => 'Rua teste',
            'address_number' => '55',
            'address_district' => 'Bairro',
            'address_zipcode' => '22222222',
            'address_city' => 'Cidade',
            'address_state' => 'ES',
            'mobile' => '21988885555',
            'telephone' => '21877776666',
            'address_complement' => 'Complement',
            "admin_comments" => ""
        ];

        $response = $this->put('v1/user/me', array_merge($data, ['password' => 'secretnovo']), $this->createAuthHeader($user, false));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200)
            ->assertJson([ 'data' => $data]);

        $response = $this->post('v1/auth/login', [
            'email' => 'user@emailupdate.com',
            'password' => 'secretnovo'
        ]);

        $json = $response->decodeResponseJson();

        $response->assertJson([
            'status' => 'ok'
        ])->assertJsonStructure([
            'status',
            'token',
            'user'
        ])->isOk();
    }

}
