<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;


class AssigneeApiTest extends RequestTestCase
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

        $this->model_data = [
            'assignee_type' => get_class($this->user),
            'assignee_id' => $this->user->id,
            'object_type' => get_class($this->post),
            'object_id' => $this->post->id,
            'can_read' => true,
            'can_write' => true,
        ];
    }

    public function testAdminCreateAssignee(): void
    {
        $assignee = $this->callStoreByUri($this->admin, 201, "/v1/assignees", $this->model_data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('assignees', array_merge(
            ['id' => $assignee['id']],
            $this->model_data
        ));

    }

    public function testAdminUpdateAssignee(): void
    {
        /** @var Assignee $assignee */
        $assignee = Assignee::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, '/v1/assignees/' . $assignee->id, [
            'can_write'=>false
        ], false)->assertJsonFragment([
            'id' => $assignee->id,
            'can_write'=>false
        ]);

        $this->assertDatabaseHas('assignees', [
            'id' => $assignee->id,
            'can_write'=>false
        ]);
    }

    public function testAdminDestroyAssignee(): void
    {
        /** @var Assignee $assignee */
        $assignee = Assignee::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/assignees/' . $assignee->id)
            ->assertJsonFragment(['message' => 'ok']);

        $assignee->refresh();
        $this->assertNotNull($assignee->deleted_at);
    }

    public function testAdminShowAssignees(): void
    {
        $assignee = Assignee::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, '/v1/assignees/' . $assignee->id)->assertJsonStructure(['data' => [
            'id',// => (int)assignee->id,
        ]]);
    }

    public function testAdminIndexAssignees(): void
    {
        Assignee::factory($this->model_data, 1);
        Assignee::factory([
            'object_type' => 'MODELO',
            'object_id' => 1234,
            'assignee_type' => get_class($this->user),
            'assignee_id' => $this->user->id,
        ], 1);

        $this->callIndexByUri($this->admin, 200, '/v1/assignees', null, 2);
        $this->callIndexByUri($this->admin, 200, '/v1/assignees', ['object_type' => 'MODELO'], 1);
        $this->callIndexByUri($this->admin, 200, '/v1/assignees', ['object' => 1234], 1);

        $this->callIndexByUri($this->admin, 200, 'v1/assignees', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

}


