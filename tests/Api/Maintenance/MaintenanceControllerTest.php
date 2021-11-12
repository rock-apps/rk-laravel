<?php

namespace Rockapps\RkLaravel\Tests\Api\Maintenance;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Banner;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class MaintenanceControllerTest extends RequestTestCase
{
    use ApiCrudTestTrait;

    public function setUp(): void
    {
        parent::setUp();
    }

    public function testMaintenance()
    {
        $this->callIndexByUri(null, 200, 'v1/maintenance/off');

        $this->callIndexByUri(null, 422, 'v1/maintenance/on')
            ->assertJsonFragment(['message'=>'Desculpe, estamos em manutenção.'])
        ;
    }


}
