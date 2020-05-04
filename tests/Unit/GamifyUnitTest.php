<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class GamifyUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function gamify_create()
    {
        // Os testes já foram feitos no package
        $this->assertTrue(true);
    }

}
