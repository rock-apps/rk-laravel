<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Services\FakerService;
use Rockapps\RkLaravel\Tests\UnitTestCase;


class FakerUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function test_company()
    {

        $this->assertStringContainsString('base64',FakerService::getImageBase64());
        $this->assertStringContainsString('base64',FakerService::getImageBase64(FakerService::IMAGE_TYPE_FOODS));
        $this->assertIsString(FakerService::getUserName());
    }

//    protected function setUp(): void
//    {
//        parent::setUp();
//    }
}
