<?php

namespace Rockapps\RkLaravel\Tests\Api\Validation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Api\Auth\SignUpRequest;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class ValidationControllerTest extends RequestTestCase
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

//        $this->user = factory(\Rockapps\RkLaravel\Models\User::class)->create(['email' => 'user@email.com', 'password' => '123456']);
    }

    public function test_model_validation_rules()
    {
        $this->callIndexByUri($this->user, 200, '/v1/validations/rules/model', [
            'model' => User::class
        ])
            ->assertJsonStructure(['data' => ['password', 'email']]);
    }

    public function test_model_validation_rules_fail()
    {
        $this->callIndexByUri($this->user, 422, '/v1/validations/rules/model', [
            'model' => 'CLASS_NOT_FOUND'
        ])
            ->assertJsonFragment(['message' => 'Modelo não encontrado.']);
    }

    public function test_request_validation_rules()
    {
        $this->callIndexByUri($this->user, 200, '/v1/validations/rules/request', [
            'request' => SignUpRequest::class
        ], null, 0)
            ->assertJsonStructure(['data' => ['password', 'email']]);
    }

    public function test_request_validation_rules_fail()
    {
        $this->callIndexByUri($this->user, 422, '/v1/validations/rules/request', [
            'request' => 'CLASS_NOT_FOUND'
        ])
            ->assertJsonFragment(['message' => 'Requisição não encontrada.']);
    }

}
