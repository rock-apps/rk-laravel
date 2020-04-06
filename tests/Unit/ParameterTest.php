<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\Parameter;
use Rockapps\RkLaravel\Tests\TestCase;

class ParameterTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function parameter_create()
    {
        $parameter = factory(Parameter::class)->create();
        $this->assertGreaterThan(0, $parameter->id);
    }
}
