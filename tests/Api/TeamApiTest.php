<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\Team;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class TeamApiTest extends RequestTestCase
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
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->model_data = [
            'type' =>  Constants::CO_TIMES,
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
        ];
    }

    public function testAdminCreateTeam(): void
    {
        $team = $this->callStoreByUri($this->admin, 201, "/v1/teams", $this->model_data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('config_options', array_merge(
            ['id' => $team['id']],
            $this->model_data
        ));

    }

    public function testAdminUpdateTeam(): void
    {
        /** @var Team $team */
        $team = Team::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, '/v1/teams/' . $team->id, [
            'name' => 'Novo nome',
            'active' => true,
        ], false)->assertJsonFragment([
            'id' => $team->id,
            'name' => 'Novo nome',
            'active' => true
        ]);

        $this->assertDatabaseHas('config_options', [
            'id' => $team->id,
            'name' => 'Novo nome',
            'active' => true
        ]);
    }

    public function testAdminDestroyTeam(): void
    {
        /** @var Team $team */
        $team = Team::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/teams/' . $team->id)
            ->assertJsonFragment(['message' => 'ok']);

        $team->refresh();
        $this->assertNotNull($team->deleted_at);
    }

    public function testAdminShowTeams(): void
    {
        $team = Team::factory();

        $this->callIndexByUri($this->admin, 200, '/v1/teams/' . $team->id)->assertJsonStructure(['data' => [
            'id',// => (int)team->id,
            'name',// => (string)team->title,
        ]]);
    }

    public function testAdminIndexTeams(): void
    {
        Team::factory(['active' => true, 'name' => 'Vendas'], 2);
        Team::factory(['active' => true, 'name' => 'Compras'], 2);
        ConfigOption::factory(['active' => true, 'name' => 'Bla bla'], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/teams', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/teams', ['name' => 'Vendas'], 2);

        $this->callIndexByUri($this->admin, 200, 'v1/teams', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

}


