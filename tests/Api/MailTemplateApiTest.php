<?php

namespace Rockapps\RkLaravel\Tests\Api;

use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\MailTemplate;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class MailTemplateApiTest extends RequestTestCase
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

        $this->model_data =  MailTemplate::factory([
//            "priority_id" => $priority->id,
//            "name" => "Tarefa Teste",
//            "start_at" => now()->startOfDay(),
//            "end_at" => now()->endOfDay(),
//            "archived" => false,
//            "status" => Task::STATUS_A_FAZER,
//            "description" => "Descrição da Atividade",
//            "assignee_id" => $user->id,
//            "category_id" => $category->id,
        ],1,[],false)->toArray();
    }

    public function testAdminCreateMailTemplate(): void
    {
        $mail_template = $this->callStoreByUri($this->admin, 201, "/v1/mail-templates", $this->model_data, false)
            ->decodeResponseJson()['data'];


        $this->assertDatabaseHas('mail_templates', array_merge(
            ['id' => $mail_template['id']],
            $this->model_data
        ));

    }

    public function testAdminUpdateMailTemplate(): void
    {
        /** @var MailTemplate $mail_template */
        $mail_template = MailTemplate::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, '/v1/mail-templates/' . $mail_template->id, [
            'name' => 'Novo nome',
        ], false)->assertJsonFragment([
            'id' => $mail_template->id,
            'name' => 'Novo nome',
        ]);

        $this->assertDatabaseHas('mail_templates', [
            'id' => $mail_template->id,
            'name' => 'Novo nome',
        ]);
    }

    public function testAdminDestroyMailTemplate(): void
    {
        /** @var MailTemplate $mail_template */
        $mail_template = MailTemplate::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/mail-templates/' . $mail_template->id)
            ->assertJsonFragment(['message' => 'ok']);

        $mail_template->refresh();
        $this->assertNotNull($mail_template->deleted_at);
    }

    public function testAdminShowMailTemplates(): void
    {
        $mail_template = MailTemplate::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, '/v1/mail-templates/' . $mail_template->id)            ->assertJsonStructure(['data' => [
                'id',// => (int)mail_template->id,
                'name',// => (string)mail_template->name,
            ]]);
    }

    public function testAdminIndexMailTemplates(): void
    {
        MailTemplate::factory([ 'name' => 'Teste'], 2);
        MailTemplate::factory([], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/mail-templates', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/mail-templates', ['name' => 'Teste'], 2);

        $this->callIndexByUri($this->admin, 200, 'v1/mail-templates', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]);
    }

}


