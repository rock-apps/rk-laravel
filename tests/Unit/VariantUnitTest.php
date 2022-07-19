<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use RkParameterSeeder;
use RkRoleTableSeeder;
use Rockapps\RkLaravel\Models\Variant;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class VariantUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testVariant(): void
    {
        $variant = Variant::factory([
//            'registration_id' => $registration->id,
        ]);

        $this->assertInstanceOf(Variant::class, $variant);
//        $this->assertEquals(Related::class, $variant->related);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new RkRoleTableSeeder())->run();
        (new RkParameterSeeder())->run();
    }
}

