<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Rockapps\RkLaravel\Models\ConfigOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class ConfigOptionUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testConfigOption(): void
    {
        $config_option = ConfigOption::factory([
//            'registration_id' => $registration->id,
        ]);

        $this->assertInstanceOf( ConfigOption::class, $config_option);
//        $this->assertEquals(Related::class, $config_option->related);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
    }
}

