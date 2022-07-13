<?php

namespace Rockapps\RkLaravel\Tests\Api\System;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class SystemControllerTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var Model|User */
    public $user_admin;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');
    }

    public function testObjectStateMachine(): void
    {
        $this->callIndexByUri(null, 200, '/v1/system/state-machine');
    }

    public function testTermTOS(): void
    {
        $this->callIndexByUri(null, 200, '/v1/states', null, null, 1);
    }

    public function testTermPrivacy(): void
    {
        $this->get('/v1/terms/privacy')
            ->assertRedirect('https://api.services.rockapps.com.br/politica-de-privacidade.pdf');
    }

}
