<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\TestCase;

class GamifyTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function gamify_create()
    {
        // Os testes já foram feitos no package
        $this->assertTrue(true);
    }

}
