<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\ObjectOption;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class ObjectOptionApiTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    public User $admin;
    public User $user;
    public array $model_data = [];

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration("/../..");

        (new \RkRoleTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = User::factory();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->config_option = ConfigOption::factory();

        $this->model_data =  ObjectOption::factory([
            'object_type' => User::class,
            'object_id' => $this->user->id,
        ],1,[],false)->toArray();
    }

    public function testAdminCreateObjectOption(): void
    {
        $object_option = $this->callStoreByUri($this->admin, 201, "/v1/object-options", $this->model_data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('object_options', array_merge(
            ['id' => $object_option['id']],
            $this->model_data
        ));

    }

    public function testAdminUpdateObjectOption(): void
    {
        /** @var ObjectOption $object_option */
        $object_option = ObjectOption::factory($this->model_data);

        $config = ConfigOption::factory();

        $this->callUpdateByUri($this->admin, 200, '/v1/object-options/' . $object_option->id, [
            'config_option_id' => $config->id,
        ], false)->assertJsonFragment([
            'id' => $object_option->id,
            'config_option_id' => $config->id,
        ]);

        $this->assertDatabaseHas('object_options', [
            'id' => $object_option->id,
            'config_option_id' => $config->id,
        ]);
    }

    public function testAdminDestroyObjectOption(): void
    {
        /** @var ObjectOption $object_option */
        $object_option = ObjectOption::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/object-options/' . $object_option->id)
            ->assertJsonFragment(['message' => 'ok']);

        $this->assertDatabaseMissing('object_options',['id'=>$object_option->id]);
    }

    public function testAdminShowObjectOptions(): void
    {
        $object_option = ObjectOption::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, '/v1/object-options/' . $object_option->id)
            ->assertJsonStructure(['data' => [
                'id',// => (int)object_option->id,
            ]]);
    }


}


