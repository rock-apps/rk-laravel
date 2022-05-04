<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class ConfigOptionApiTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $admin;
    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user;
    /* @var \Illuminate\Database\Eloquent\Model|Category */
    public $category;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();

        $this->admin = factory(User::class)->create();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = factory(User::class)->create();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->category = factory(Category::class)->create();
    }

    public function testAdminCreateConfigOption()
    {
        $data = [
            'slug' => 'chave A',
            'type' => 'DEPTO',
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
        ];

        $config_option = $this->callStoreByUri($this->admin, 201, "/v1/config-options", $data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('config_options', [
            'slug' => Str::slug('chave A'),
            'type' => Str::slug('DEPTO'),
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
            'id' => $config_option['id']
        ]);

    }

    public function testAdminUpdateConfigOption()
    {
        /** @var ConfigOption config_option */
        $config_option = ConfigOption::factory();

        $this->callUpdateByUri($this->admin, 200, '/v1/config-options/' . $config_option->id, [
            'slug' => 'chave A',
            'type' => 'DEPTO',
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
        ], false)->assertJsonFragment([
            'type' => Str::slug('DEPTO'),
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
            'id' => $config_option['id']
        ]);

        $this->assertDatabaseHas('config_options', [
            'type' => Str::slug('DEPTO'),
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
            'id' => $config_option['id']
        ]);
    }

    public function testAdminDestroyConfigOption()
    {
        /** @var ConfigOption config_option */
        $config_option = ConfigOption::factory();

        $this->callDestroyByUri($this->admin, 200, '/v1/config-options/' . $config_option->id)
            ->assertJsonFragment(['message' => 'ok']);

        $config_option->refresh();
        $this->assertNotNull($config_option->deleted_at);
    }

    public function testAdminIndexConfigOptions()
    {
        ConfigOption::factory(['active' => true, 'name' => 'Teste'], 2);
        ConfigOption::factory(['active' => false, 'object_type' => 'MODEL'], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/config-options', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/config-options', ['active' => true], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/config-options', ['name' => 'Teste'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/config-options', ['object_type' => 'MODEL'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/config-options', ['name' => 'Teste', 'active' => false], 0);

        $this->callIndexByUri($this->admin, 200, 'v1/config-options', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

    public function testAdminShowConfigOptions()
    {
        $config_option = ConfigOption::factory();

        $this->callIndexByUri($this->admin, 200, '/v1/config-options/' . $config_option->id)->assertJsonStructure(['data' => [
            'id',// => (int)config_option->id,
            'name',// => (string)config_option->title,
        ]]);
    }

}


