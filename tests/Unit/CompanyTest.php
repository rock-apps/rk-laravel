<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Tests\UnitTestCase;


class CompanyTest extends UnitTestCase
{
    use RefreshDatabase;

    public function test_company()
    {
        /** @var Category $category */
        /** @var Company $company */
        $category = factory(Category::class)->create();
        $company = factory(\Rockapps\RkLaravel\Models\Company::class)->states(['with-media'])->create([
            'object_type' => get_class($category),
            'object_id' => $category->id,
        ]);
        $this->assertNotNull($company->image);
        $this->assertCount(1,$company->media);
        $this->assertInstanceOf(\Rockapps\RkLaravel\Models\Company::class, $company);
        $this->assertInstanceOf(Category::class, $company->object);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
        (new \RkParameterSeeder())->run();
    }
}
