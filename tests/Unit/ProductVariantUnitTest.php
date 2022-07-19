<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RkParameterSeeder;
use RkRoleTableSeeder;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Product;
use Rockapps\RkLaravel\Models\ProductVariant;
use Rockapps\RkLaravel\Models\Variant;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class ProductVariantUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testProductVariant(): void
    {
        /** @var Category $category */
        /** @var Product $product */
        $category_a = factory(Category::class)->create(['model_type' => Product::class]);

        $company = factory(Company::class)->create();
        $product = factory(\Rockapps\RkLaravel\Models\Product::class)->states(['with-media'])->create([
            'company_id' => $company->id,
        ])
            ->attachCategories([$category_a->id]);

        $v1 = Variant::factory();

        try {
            ProductVariant::factory(['product_id' => $product->id, 'variant_id' => $v1->id,]);
        } catch (Exception $exception) {
            $this->assertEquals('Esta variante não possui nenhuma categoria deste produto.', $exception->getMessage());
        }

        $v1->attachCategories([$category_a->id]);

        $product_variant = ProductVariant::factory(['product_id' => $product->id, 'variant_id' => $v1->id,]);

        $this->assertInstanceOf(ProductVariant::class, $product_variant);
        $this->assertInstanceOf(Product::class, $product_variant->product);
        $this->assertInstanceOf(Variant::class, $product_variant->variant);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new RkRoleTableSeeder())->run();
        (new RkParameterSeeder())->run();
    }
}

