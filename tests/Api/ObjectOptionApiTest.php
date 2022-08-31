<?php

namespace Rockapps\RkLaravel\Tests\Api;

use App\Models\User;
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
//        $this->setupMigration("/../..");

        (new \RkRoleTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = User::factory();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->model_data =  ObjectOption::factory([
//            "priority_id" => $priority->id,
//            "title" => "Tarefa Teste",
//            "start_at" => now()->startOfDay(),
//            "end_at" => now()->endOfDay(),
//            "archived" => false,
//            "status" => Task::STATUS_A_FAZER,
//            "description" => "Descrição da Atividade",
//            "assignee_id" => $user->id,
//            "category_id" => $category->id,
        ],1,[],false)->toArray();
    }

    public function testAdminCreateObjectOption(): void
    {
        $object_option = $this->callStoreByUri($this->admin, 201, "/v1/object-options", $this->model_data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('media', [
            'model_type' => ObjectOption::class,
            'model_id' => $object_option['id']
        ]);

        $this->assertDatabaseHas('object_options', array_merge(
            ['id' => $object_option['id']],
            $this->model_data
        ));

    }

    public function testAdminUpdateObjectOption(): void
    {
        /** @var ObjectOption $object_option */
        $object_option = ObjectOption::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, '/v1/object-options/' . $object_option->id, [
            'title' => 'Novo nome',
            'active' => true,
            'image_upload' => Constants::LOGO_RK_B64
        ], false)->assertJsonFragment([
            'id' => $object_option->id,
            'title' => 'Novo nome',
            'active' => true
        ]);

        $this->assertDatabaseHas('object_options', [
            'id' => $object_option->id,
            'title' => 'Novo nome',
            'active' => true
        ]);
    }

    public function testAdminDestroyObjectOption(): void
    {
        /** @var ObjectOption $object_option */
        $object_option = ObjectOption::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/object-options/' . $object_option->id)
            ->assertJsonFragment(['message' => 'ok']);

        $object_option->refresh();
        $this->assertNotNull($object_option->deleted_at);
    }

    public function testAdminShowObjectOptions(): void
    {
        $object_option = ObjectOption::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, '/v1/object-options/' . $object_option->id)            ->assertJsonStructure(['data' => [
                'id',// => (int)object_option->id,
                'title',// => (string)object_option->title,
            ]]);
    }

    public function testAdminIndexObjectOptions(): void
    {
        ObjectOption::factory(['active' => true, 'title' => 'Teste'], 2);
        ObjectOption::factory(['active' => false, 'object_type' => 'MODEL', 'object_id' => 1234], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/object-options', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/object-options', ['active' => true], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/object-options', ['title' => 'Teste'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/object-options', ['object_type' => 'MODEL'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/object-options', ['object_id' => 1234], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/object-options', ['title' => 'Teste', 'active' => false], 0);

        $this->callIndexByUri($this->admin, 200, 'v1/object-options', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

}


