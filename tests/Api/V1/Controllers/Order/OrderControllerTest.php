<?php

namespace App\Functional\Api\V1\Controllers\User;

use App\Models\Category;
use Rockapps\RkLaravel\Models\Order;
use App\Models\User;
use App\TestCase;
use Rockapps\RkLaravel\Models\Role;

class OrderControllerTest extends TestCase
{
    /**
     * @test
     *
     * Test: POST /v1/orders.
     */
    public function testCustomerCreateNewOrder()
    {
        $this->setUpUsers();
        /** @var Category $category */
        $category = Category::all()->random(1)->first();
        $order_data = [
            'comments_customer' => 'Gostaria de um Broder para ir à farmácia',
            'due_at' => $this->faker->dateTimeBetween('now', '+ 2 hours'),
            'address' => $this->faker->streetAddress,
            'address_state' => $this->faker->stateAbbr,
            'address_district' => 'Água Verde',
            'address_city' => $this->faker->city,
            'address_zipcode' => $this->faker->postcode,
            'long' => $this->faker->latitude,
            'lat' => $this->faker->longitude,
            'category_id' => $category->id,
        ];
        $response = $this->post('v1/orders/', $order_data, $this->createAuthHeader($this->user_customer, false));
        $json = $response->decodeResponseJson();
        print_r($json);
        /** @var Order $order */
        $order = Order::findOrFail($json['data']['id']);
        self::assertEquals($order->value_total,$order->factor_initial*$category->hourly_cost);
        $response->assertStatus(201);

    }

    /**
     * Get all orders available to broder
     * @test
     *
     * Test: GET /orders/available.
     */
    public function testBroderGetOrdersAvailable()
    {
        // CHANGE STATUS FROM DUE AT TO PENDING BRODER
        $orders = Order::where('status',Order::STATUS_WAITING_DUE_AT)->get();
        foreach ($orders as $order) {
            $order->status = Order::STATUS_WAITING_BRODER;
            $order->save();
        }
        $this->setUpUsers();

        $response = $this->get('v1/orders/available', $this->createAuthHeader($this->user_broder, false));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200);
        self::assertGreaterThan(0,count($json['data']));

        /** @var Order $order */
        $order = Order::findOrFail($json['data'][0]['id']);
        $response = $this->put("v1/orders/{$order->id}/assign", [], $this->createAuthHeader($this->user_broder, false));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200);
    }

    /**
     * @test
     *
     * Test: POST /api/user/{user_id}/role/{role_id}.
     */
    public function testAddRole()
    {
        $this->setUpUsers();
        /** @var User $user */
        $user = factory(User::class)->create();
        $user->save();

        $role_admin = Role::where('name', 'admin')->first();

        $response = $this->post('v1/user/' . $user->id . '/role/' . $role_admin->id, [], $this->createAuthHeader($this->user_admin));
        $json = $response->decodeResponseJson();
        $response->assertStatus(201);

        $this->assertTrue($user->hasRole($role_admin->name));
    }

    /**
     * @test
     *
     * Test: DELETE /api/product/{product_id}/category/{category_id}.
     */
    public function testRemoveRole()
    {
        $this->setUpUsers();
        /** @var User $user */
        $user = factory(User::class)->create();
        $user->saveOrFail();
        $role_admin = Role::where('name', 'admin')->first();
        $user->attachRole($role_admin);

        $response = $this->delete('v1/user/' . $user->id . '/role/' . $role_admin->id, [], $this->createAuthHeader($this->user_admin));
        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]);

        $this->assertFalse($user->hasRole($role_admin->name));
    }


}
