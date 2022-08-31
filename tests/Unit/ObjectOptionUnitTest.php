<?php


namespace Rockapps\RkLaravel\Tests\Unit;

use Rockapps\RkLaravel\Models\ObjectOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class ObjectOptionUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testObjectOption(): void
    {
        $object_option = ObjectOption::factory([
            'registration_id' => $registration->id,
       ]);

        $this->assertInstanceOf( ObjectOption::class, $object_option);
        $this->assertEquals(Related::class, $object_option->related);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RoleTableSeeder())->run();
        (new \ParameterSeeder())->run();
    }
}

