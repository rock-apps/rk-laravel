<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;


class RateApiTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;


    public User $admin;
    public array $model_data;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();
        (new \RkConfigOptionTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = User::factory();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->post = Post::factory([]);
    }

    public function testAdminRate(): void
    {
        $this->assertEquals(0, $this->post->ratingsCount());
        $this->assertFalse($this->admin->isRated($this->post));

        $this->callUpdateByUri($this->admin, 200, "/v1/posts/{$this->post->id}/rate", [
            'value' => 4,
            'description' => 'teste'
        ]);

        $this->assertEquals(1, $this->post->ratingsCount());
        $this->assertTrue($this->admin->isRated($this->post));
    }

}


