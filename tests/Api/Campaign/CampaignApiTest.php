<?php

namespace Rockapps\RkLaravel\Tests\Api\Campaign;

use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Campaign;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class CampaignApiTest extends RequestTestCase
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
        $this->setupMigration("/../..");

        (new \RkRoleTableSeeder())->run();

        $this->admin = factory(User::class)->create();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = factory(User::class)->create();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->category = factory(Category::class)->create();
    }

    public function testAdminCreateCampaign()
    {
        $data = [
            'title' => 'Campaign teste',
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'active' => false,
            'image_upload' => Constants::LOGO_RK_B64
        ];

        $campaign = $this->callStoreByUri($this->admin, 201, "/v1/campaigns", $data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas('media', [
            'model_type' => Campaign::class,
            'model_id' => campaign['id']
        ]);

        $this->assertDatabaseHas('Campaigns', [
            'id' => campaign['id'],
            'object_type' => get_class($this->category),
            'object_id' => $this->category->id,
            'active' => false,
        ]);

    }

    public function testAdminUpdateCampaign()
    {
        /** @var Campaign campaign */
        $campaign = Campaign::factory();

        $this->callUpdateByUri($this->admin, 200, '/v1/campaigns/' . $campaign->id, [
            'title' => 'Novo nome',
            'active' => true,
            'image_upload' => Constants::LOGO_RK_B64
        ], true)->assertJsonFragment([
            'id' => $campaign->id,
            'title' => 'Novo nome',
            'active' => true
        ]);

        $this->assertDatabaseHas('campaigns', [
            'id' => $campaign->id,
            'title' => 'Novo nome',
            'active' => true
        ]);
    }

    public function testAdminDestroyCampaign()
    {
        /** @var Campaign campaign */
        $campaign = Campaign::factory();

        $this->callDestroyByUri($this->admin, 200, '/v1/campaigns/' . $campaign->id)
            ->assertJsonFragment(['message' => 'ok']);

        $campaign->refresh();
        $this->assertNotNull($campaign->deleted_at);
    }

    public function testAdminIndexCampaigns()
    {
        Campaign::factory(['active' => true, 'title' => 'Teste'], 2);
        Campaign::factory(['active' => false, 'object_type' => 'MODEL', 'object_id' => 1234], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', ['active' => true], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', ['title' => 'Teste'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', ['object_type' => 'MODEL'], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', ['object_id' => 1234], 2);
        $this->callIndexByUri($this->admin, 200, '/v1/campaigns', ['title' => 'Teste', 'active' => false], 0);

        $this->callIndexByUri($this->admin, 200, 'v1/campaigns', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

    public function testAdminShowCampaigns()
    {
        $campaign = Campaign::factory();

        $this->callIndexByUri($this->admin, 200, '/v1/campaigns/' . $campaign->id)            ->assertJsonStructure(['data' => [
                'id',// => (int)campaign->id,
                'title',// => (string)campaign->title,
            ]]);
    }

}


