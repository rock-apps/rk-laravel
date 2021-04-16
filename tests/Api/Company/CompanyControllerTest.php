<?php

namespace Rockapps\RkLaravel\Tests\Api\Company;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class CompanyControllerTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|\Rockapps\RkLaravel\Models\User */
    public $user_admin;
    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user_user;
    /* @var \Illuminate\Database\Eloquent\Model|Category */
    public $category;
    /** @var \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|Role|null */
    public $role;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();
        $this->role = Role::whereName(Constants::ROLE_ADMIN)->first();
        $this->user_admin = factory(User::class)->create(['email' => 'test@email.com', 'password' => '123456']);
        $this->user_admin->attachRole($this->role);

        $this->user_user = factory(\Rockapps\RkLaravel\Models\User::class)->create(['email' => 'user@email.com', 'password' => '123456']);
        $this->category = factory(\Rockapps\RkLaravel\Models\Category::class)->create();

    }

    public function testCreateCompany()
    {
        $data = [
            'title' => 'Company teste',
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'active' => false,
            'image_upload' => Constants::LOGO_RK_B64
        ];

        $company = $this->callStoreByUri($this->user_admin, 201, '/v1/companys', $data, true)->decodeResponseJson()['data'];

        $this->assertDatabaseHas('media', [
            'model_type' => Company::class,
            'model_id' => $company['id']
        ]);
        $this->assertDatabaseHas('companys', [
            'id' => $company['id'],
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'active' => false,
        ]);

    }

    public function testUpdateCompany()
    {
        $company = factory(Company::class)->create([
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'active' => false,
        ]);

        $this->callUpdateByUri($this->user_admin, 200, '/v1/companys/' . $company->id, [
            'title' => 'Novo nome',
            'active' => true,
            'image_upload' => Constants::LOGO_RK_B64
        ], true)->assertJsonFragment([
            'id' => $company->id,
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'title' => 'Novo nome',
            'active' => true
        ]);

        $this->assertDatabaseHas('companys', ['id' => $company->id,
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'title' => 'Novo nome',
            'active' => true
        ]);
    }

    public function testDestroyCompany()
    {
        $company = factory(Company::class)->create();

        $this->callDestroyByUri($this->user_admin, 200, "v1/companys/" . $company->id)
            ->assertJsonFragment(['message' => 'ok']);

        $company->refresh();
        $this->assertNotNull($company->deleted_at);
    }

    public function testIndexCompanys()
    {
        factory(Company::class, 2)->create(['active' => true, 'title' => 'Teste']);
        factory(Company::class, 2)->create(['active' => false, 'object_type' => 'MODEL', 'object_id' => 1234]);

        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', null, 4);
        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', ['active' => true], 2);
        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', ['title' => 'Teste'], 2);
        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', ['object_type' => 'MODEL'], 2);
        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', ['object_id' => 1234], 2);
        $this->callIndexByUri($this->user_admin, 200, '/v1/companys', ['title' => 'Teste', 'active' => false], 0);

        $this->callIndexByUri($this->user_admin, 200, 'v1/companys', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

    public function testShowCompanys()
    {
        $company = factory(Company::class)->create(['active' => true, 'title' => 'Teste']);

        $this->callIndexByUri($this->user_admin, 200, '/v1/companys/' . $company->id)
            ->assertJsonStructure(['data' => [
                'id',// => (int)$company->id,
                'title',// => (string)$company->title,
                'object_id',// => (int)$company->object_id,
                'object_type',// => (string)$company->object_type,
                'active',// => (boolean)$company->active,
                'link_url',// => (string)$company->link_url,
                'image',// => (string)$company->image,
                'position',// => (string)$company->position,
                'medias',// => $this->transformMedias($company),
                'created_at',// => (string)$company->created_at,
                'updated_at',// => (string)$company->updated_at,
                'deleted_at',// => isset($company->deleted_at) ? (string)$company->deleted_at : null,
            ]]);
    }

}
