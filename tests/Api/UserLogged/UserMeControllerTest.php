<?php

namespace Rockapps\RkLaravel\Tests\Api\UserLogged;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class UserMeControllerTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();

        $this->user = factory(User::class)->create(['email' => 'test@email.com', 'password' => '123456']);
    }

    public function testGetMe()
    {
        $this->callIndexByUri($this->user, 200, 'v1/user/me')->assertJson([
            'data' => [
                'email' => 'test@email.com',
            ],
        ])->isOk();
    }


    public function testUpdateMe()
    {

        $data = [
            'email' => 'user@emailupdate.com',
            'mobile' => '21988885555',
            'telephone' => '21877776666',
        ];

        $this->callUpdateByUri($this->user, 200, 'v1/user/me', array_merge($data, ['password' => 'secretnovo']))
            ->assertJson(['data' => $data]);

        $response = $this->post('v1/auth/login', [
            'email' => 'user@emailupdate.com',
            'password' => 'secretnovo'
        ]);

    }
}
