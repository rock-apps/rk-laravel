<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Tests\UnitTestCase;


class CompanyEmployeeTest extends UnitTestCase
{
    use RefreshDatabase;

    public function test_company():void
    {
        /** @var Company $company */
        factory(Category::class)->create();
        $company = factory(\Rockapps\RkLaravel\Models\Company::class)->states(['with-employees'])->create();
        $this->assertCount(2,$company->employees);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
        (new \RkParameterSeeder())->run();
    }
}
