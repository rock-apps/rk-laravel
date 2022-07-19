<?php

namespace Rockapps\RkLaravel\Tests\Api\Variant;

use Illuminate\Foundation\Testing\RefreshDatabase;
use RkRoleTableSeeder;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Models\Variant;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class VariantApiTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    public \Rockapps\RkLaravel\Models\User $admin;
    public \Rockapps\RkLaravel\Models\User $user;
    public array $model_data = [];

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration("/../..");

        (new RkRoleTableSeeder())->run();

//        (new RkVariantTableSeeder())->run();
//        (new VariantTableSeeder())->run();
//        (new CategoryVariantTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = User::factory();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->model_data = Variant::factory([
//            "priority_id" => $priority->id,
//            "title" => "Tarefa Teste",
//            "start_at" => now()->startOfDay(),
//            "end_at" => now()->endOfDay(),
//            "archived" => false,
//            "status" => Task::STATUS_A_FAZER,
//            "description" => "Descrição da Atividade",
//            "assignee_id" => $user->id,
//            "category_id" => $category->id,
        ], 1, [], false)->toArray();
    }

    public function testAdminCreateVariant(): void
    {
        $variant = $this->callStoreByUri($this->admin, 201, "/v1/variants", $this->model_data, false)
            ->decodeResponseJson()['data'];

        $this->assertDatabaseHas(
            'variants',
            array_merge(
                ['id' => $variant['id']],
                $this->model_data
            )
        );
    }

    public function testAdminUpdateVariant(): void
    {
        /** @var Variant $variant */
        $variant = Variant::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, '/v1/variants/' . $variant->id, [
            'name' => 'Novo nome',
            'active' => true,
            'image_upload' => Constants::LOGO_RK_B64
        ], false)->assertJsonFragment([
            'id' => $variant->id,
            'name' => 'Novo nome',
        ]);

        $this->assertDatabaseHas('variants', [
            'id' => $variant->id,
            'name' => 'Novo nome',
        ]);
    }

    public function testAdminDestroyVariant(): void
    {
        /** @var Variant $variant */
        $variant = Variant::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, '/v1/variants/' . $variant->id)
            ->assertJsonFragment(['message' => 'ok']);

        $variant->refresh();
        $this->assertNotNull($variant->deleted_at);
    }

    public function testAdminShowVariants(): void
    {
        $variant = Variant::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, '/v1/variants/' . $variant->id)->assertJsonStructure([
            'data' => [
                'id',// => (int)variant->id,
                'name',// => (string)variant->title,
            ]
        ]);
    }

    public function testAdminIndexVariants(): void
    {
        Variant::factory(['name' => 'Teste Index'], 2);
        Variant::factory(['sequence' => 2], 2);

        $this->callIndexByUri($this->admin, 200, '/v1/variants', null, 4);
        $this->callIndexByUri($this->admin, 200, '/v1/variants', ['name' => 'Teste Index'], 2);

        $this->callIndexByUri($this->admin, 200, 'v1/variants', ['page' => 1, 'per_page' => 2], 2)
            ->assertJsonStructure(
                ['meta' => ['pagination' => ['total', 'count', 'per_page', 'current_page', 'total_pages']]]
            );
    }

//    public function test_user_see_available_variants()
//    {
//        $user = factory(User::class)->states([Constant::ROLE_USER])->create();
//        $company = $this->createCompanyReady();
//        $parent = $company->products[0];
//        /** @var Product $p0 */
//        $p0 = $company->products()->whereNotNull('parent_id')->get()[0]; // child 1
//        $p1 = $company->products()->whereNotNull('parent_id')->get()[1];// child 2
//
//        $c1 = Category::all()[0];
//        $c2 = Category::all()[1];
//
//        $p0->attachCategories([$c1->id]);
//        $p1->attachCategories([$c2->id]);
//
//        /** @var Variant $v */
//        $v1 = Variant::create(['type' => 'cor', 'name' => 'vermelho', 'value' => 'vermelho']);
//        $v2 = Variant::create(['type' => 'cor', 'name' => 'azul', 'value' => 'azul']);
//        Variant::create(['type' => 'cor', 'name' => 'verde', 'value' => 'verde']);
//        $v1->attachCategories([$p0->categories[0]->id]);
//        $v2->attachCategories([$p1->categories[0]->id]);
//
//        $this->callIndexByUri($user, 200, 'v1/variants', null, 0);
//
//        $p0->updateProductVariants([$v1->id]);
//
//        $this->callIndexByUri($user, 200, 'v1/variants', null, 1);
//
//        $p1->updateProductVariants([$v2->id]);
//
//        ProductStock::create(['product_id' => $p0->id, 'mode' => 'ADD', 'quantity' => 10]);
//        ProductStock::create(['product_id' => $p1->id, 'mode' => 'ADD', 'quantity' => 10]);
//
//        $p0->refresh();
//        $p1->refresh();
//
//        $this->assertEquals(20, $p0->balance);
//        $this->assertEquals(10, $p1->balance);
//
//        # Sem company - busca por produtos com saldo
//        $this->callIndexByUri($user, 200, 'v1/variants', null, 2);
//
//        # Com company e com saldo de produto
//        $this->callIndexByUri($user, 200, 'v1/variants', ['company' => $company->id], 2);
//
//        ProductStock::create(['product_id' => $p0->id, 'mode' => 'REMOVE', 'quantity' => 20]);
//        $p0->updateBalance();
//        $p0->save();
//        $this->assertEquals(0, $p0->getBalance());
//        $this->assertEquals(0, $p0->balance);
//
//        # Com company e sem saldo de produto
//        $this->callIndexByUri($user, 200, 'v1/variants', ['company' => $company->id], 1);
//    }
//
//    public function test_admin_post_put_delete_variants()
//    {
//        $admin = factory(User::class)->states([Constant::ROLE_ADMIN])->create();
//
//        $category = factory(Category::class)->create(['model_type' => Product::class]);
//        $category2 = factory(Category::class)->create(['model_type' => Product::class]);
//
//        $this->callStoreByUri($admin->toArray(), 201, '/v1/variants', [
//            'type' => 'cor',
//            'name' => 'vermelho',
//            'value' => 'vermelho',
//            'categories' => [$category->id, $category2->id]
//        ], false)->assertJsonFragment(['type' => 'COR']);
//
//        $variant = Variant::firstOrFail();
//
//        $this->callUpdateByUri($admin->toArray(), 200, 'v1/variants/' . $variant->id, [
//            'type' => 'cor',
//            'value' => 'verde',
//            'name' => 'vermelho',
//            'categories' => [$category2->id]
//        ], false)->assertJsonFragment(['value' => 'VERDE']);
//
//        $this->callDestroyByUri($admin->toArray(), 200, 'v1/variants/' . $variant->id)->assertJsonFragment(
//            ['message' => 'ok']
//        );
//        $variant->refresh();
//        $this->assertNotNull($variant->deleted_at);
//    }
//
//    public function test_only_admin_can_post_put_delete_variants()
//    {
//        $prestador = factory(User::class)->states([Constant::ROLE_PRESTADOR])->create();
//        $variant = factory(Variant::class)->create();
//
//        $this->callStoreByUri($prestador->toArray(), 422, '/v1/variants', [
//            'type' => 'cor',
//            'value' => 'vermelho',
//            'name' => 'vermelho',
//            'categories' => [1]
//        ],)->assertJsonFragment(['message' => 'Você não tem permissão para acessar essas informações.']);
//
//        $this->callUpdateByUri($prestador->toArray(), 422, 'v1/variants/' . $variant->id, [
//            'type' => 'cor',
//            'value' => 'verde',
//            'name' => 'vermelho',
//            'categories' => [1]
//        ],)->assertJsonFragment(['message' => 'Você não tem permissão para acessar essas informações.']);
//
//        $this->callDestroyByUri($prestador->toArray(), 422, 'v1/variants/' . $variant->id)
//            ->assertJsonFragment(['message' => 'Você não tem permissão para acessar essas informações.']);
//
//        $variant->refresh();
//        $this->assertNull($variant->deleted_at);
//    }
//
//    public function test_prestador_gerente_vendedor_estoquista_can_view_variants()
//    {
//        $prestador = factory(User::class)->states([Constant::ROLE_PRESTADOR])->create();
//        $gerente = factory(User::class)->states([Constant::ROLE_GERENTE])->create();
//        $vendedor = factory(User::class)->states([Constant::ROLE_VENDEDOR])->create();
//        $estoquista = factory(User::class)->states([Constant::ROLE_ESTOQUISTA])->create();
//        $variant1 = factory(Variant::class)->create();
//        $variant2 = factory(Variant::class)->create();
//
//        $category = factory(Category::class)->create(['model_type' => Product::class]);
//
//        $categoryVariant = new CategoryVariant();
//        $categoryVariant->category_id = $category->id;
//        $categoryVariant->variant_id = $variant2->id;
//        $categoryVariant->save();
//        $categoryVariant->refresh();
//
//        $this->callIndexByUri($prestador->toArray(), 200, '/v1/variants', null, 8, false);
//        $this->callIndexByUri($gerente->toArray(), 200, '/v1/variants/' . $variant1->id, null, 5, false);
//
//        $this->callIndexByUri($vendedor->toArray(), 200, '/v1/variants', null, 8, false);
//        $this->callIndexByUri(
//            $estoquista->toArray(),
//            200,
//            '/v1/variants/' . $variant1->id,
//            null,
//            5,
//            false
//        )->decodeResponseJson();
//
//        $this->callIndexByUri($prestador->toArray(), 200, '/v1/variants', ['categories' => [$category->id]], 1, false);
//    }
//
//    public function test_post_put_products_with_children()
//    {
//        $company = self::createCompany();
//        $prestador = $company->responsible;
//
//        $variant = Variant::factory();
//        $variant2 = Variant::factory();
//        $variant3 = Variant::factory();
//
//        CategoryVariant::factory(
//            ['category_id' => $company->products[0]->categories[0]->id, 'variant_id' => $variant->id]
//        );
//        CategoryVariant::factory(
//            ['category_id' => $company->products[0]->categories[0]->id, 'variant_id' => $variant2->id]
//        );
//        CategoryVariant::factory(
//            ['category_id' => $company->products[0]->categories[0]->id, 'variant_id' => $variant3->id]
//        );
//
//        $productBase = $this->callStoreByUri($prestador->toArray(), 201, '/v1/products', [
//            'name' => 'Product 1',
//            'description' => 'Only for test',
//            'categories' => [$company->products[0]->categories[0]->id],
//            'promo_value' => 50,
//            'unit_value' => 99.99,
//            'peso' => 300,
//            'comprimento' => 50,
//            'largura' => 50,
//            'altura' => 5,
//            'company_id' => $company->id,
//            'news_of_week' => true,
//            'children' => [
//                [
//                    'name' => 'Product Child 1',
//                    'description' => 'Only for test',
//                    'variants' => [$variant->id],
//                    'stock' => 10,
//                    'medias_upload' => [self::LOGO_RK_B64]
//                ],
//                [
//                    'name' => 'Product Child 2',
//                    'description' => 'Only for test',
//                    'variants' => [$variant2->id],
//                    'stock' => 20,
//                    'medias_upload' => [self::LOGO_RK_B64]
//                ],
//            ],
//        ])->decodeResponseJson()['data'];
//
//        /** @var Product $productBase */
//        /** @var Product $productChild1 */
//        /** @var Product $productChild2 */
//        $productBase = Product::findOrFail($productBase['id']);
//        $productChild1 = Product::findOrFail($productBase->productChildren[0]->id);
//        $productChild2 = Product::findOrFail($productBase->productChildren[1]->id);
//        $this->assertEquals($productBase->id, $productChild1->parent_id);
//        $this->assertEquals(10, $productChild1->balance);
//
//        $this->assertEquals($productBase->id, $productChild2->parent_id);
//        $this->assertEquals(20, $productChild2->balance);
//
//        $productBase = $this->callUpdateByUri($prestador->toArray(), 200, "/v1/products/$productBase->id", [
//            'name' => 'Product 1',
//            'description' => 'Only for test',
//            'categories' => [$company->products[0]->categories[0]->id],
//            'promo_value' => 50,
//            'unit_value' => 99.99,
//            'peso' => 300,
//            'comprimento' => 50,
//            'largura' => 50,
//            'altura' => 5,
//            'company_id' => $company->id,
//            'news_of_week' => true,
//            'children' => [
//                [
//                    'name' => 'Product Child 1',
//                    'description' => 'Only for test',
//                    'variants' => [$variant->id],
//                    'stock' => 10,
//                    'medias_upload' => [self::LOGO_RK_B64]
//                ],
//                [
//                    'name' => 'Product Child 2',
//                    'description' => 'Only for test',
//                    'variants' => [$variant2->id],
//                    'stock' => 20,
//                    'medias_upload' => [self::LOGO_RK_B64]
//                ],
//            ],
//            'add_children' => [
//                [
//                    'name' => 'Product Child 3',
//                    'description' => 'Only for test',
//                    'variants' => [$variant3->id],
//                    'stock' => 30,
//                ],
//            ],
//        ])->decodeResponseJson()['data'];
//
//        /** @var Product $productBase */
//        /** @var Product $productChild1 */
//        /** @var Product $productChild2 */
//        $productBase = Product::findOrFail($productBase['id']);
//        $productChild1 = Product::findOrFail($productBase->productChildren[0]->id);
//        $productChild2 = Product::findOrFail($productBase->productChildren[1]->id);
//        $productChild3 = Product::findOrFail($productBase->productChildren[2]->id);
//
//        $this->assertEquals($productBase->id, $productChild1->parent_id);
//        $this->assertEquals(10, $productChild1->balance);
//
//        $this->assertEquals($productBase->id, $productChild2->parent_id);
//        $this->assertEquals(20, $productChild2->balance);
//
//        $this->assertEquals($productBase->id, $productChild3->parent_id);
//        $this->assertEquals(30, $productChild3->balance);
//    }
}


