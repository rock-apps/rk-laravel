<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\Meta\MetaBag;
use Rockapps\RkLaravel\Helpers\Meta\MetaMessage;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class MetaMessageUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    function test_meta():void
    {
        /** @var MetaBag $bag */
        $bag = app('meta-bag');
        $this->assertInstanceOf(MetaBag::class, $bag);

        $this->assertEmpty($bag->toArray());

        MetaMessage::addFlash('title', 'ID');
        MetaMessage::addFlash('title', 'ID2');

        $this->assertCount(2, $bag->toArray());

        app('meta-bag')->clear();

        $this->assertEmpty($bag->toArray());
    }

}
