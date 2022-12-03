<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use App\SampleModels\SampleModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RkParameterSeeder;
use RkRoleTableSeeder;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\UnitTestCase;


class ModelBaseTest extends UnitTestCase
{
    use RefreshDatabase;

    public function test_role_fillable(): void
    {
        $user_role = Role::firstOrCreate(['name' => 'userA', 'display_name' => "user",]);
        $customer_role = Role::firstOrCreate(['name' => 'customerA', 'display_name' => "customer",]);

        $user = User::factory();
        $user->attachRole($user_role);
        $customer = User::factory();
        $customer->attachRole($customer_role);

        $model_user = new SampleModel();
        $model_user->fillWithRole(['a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5], $user);
        $model_customer = new SampleModel();
        $model_customer->fillWithRole(['a' => 1, 'b' => '2', 'c' => 3, 'd' => 4, 'e' => 5], $customer);

//        'user' => ['b', 'c'],
//        'customer' => ['c', 'd'],

        $this->assertNull($model_user->a);
        $this->assertNotNull($model_user->b);
        $this->assertNotNull($model_user->c);
        $this->assertNull($model_user->d);
        $this->assertNull($model_user->e);

        $this->assertNull($model_customer->a);
        $this->assertNull($model_customer->b);
        $this->assertNotNull($model_customer->c);
        $this->assertNotNull($model_customer->d);
        $this->assertNull($model_customer->e);

    }

    public function test_factory_attributes(): void
    {
        $category = Category::factory([
            'name' => 'T1'
        ]);
        $this->assertInstanceOf(\Rockapps\RkLaravel\Models\Category::class, $category);
        $this->assertEquals('T1', $category->name);
    }

    public function test_factory_state(): void
    {
        /**
         * O teste é no model user mas o método é igual ao ModelBase
         */
        $user = User::factory([], 1, [Constants::ROLE_USER]);
        $this->assertTrue($user->hasRole(Constants::ROLE_USER));
    }

    public function test_factory_make(): void
    {
        /**
         * O teste é no model user mas o método é igual ao ModelBase
         */
        $user = User::factory([], 1, [], false);
        $this->assertNull($user->id);
    }

    public function test_factory_qty(): void
    {
        $category = Category::factory();
        $this->assertInstanceOf(\Rockapps\RkLaravel\Models\Category::class, $category);

        $categories = Category::factory([], 10);
        $this->assertCount(10, $categories);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new RkRoleTableSeeder())->run();
        (new RkParameterSeeder())->run();
    }
}
