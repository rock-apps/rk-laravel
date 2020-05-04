<?php

namespace App\Functional\Api\V1\Controllers\UserManagement;

use App\Category;
use App\Models\User;
use App\Product;
use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Rockapps\RkLaravel\Models\Role;

class UserManagementControllerTest extends TestCase
{
    /**
     * @test
     *
     * Test: GET /api/users.
     */
    use DatabaseMigrations;

    public function testGetAllUsers()
    {
        $this->seed();
        $this->setUpUsers();

        $response = $this->get('v1/users', $this->createAuthHeader($this->user_admin));
        $json = $response->assertStatus(200)->decodeResponseJson();
        $this->assertEquals(User::all()->count(), count($json['data']));;

        $response = $this->get('v1/users', $this->createAuthHeader($this->user_regular));
        $json = $response->assertStatus(403)->decodeResponseJson();
    }

    /**
     * @test
     *
     * Test: GET /api/product.
     */
    public function testGetSpecificUser()
    {
        $this->setUpUsers();
        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
        ];
        $user = factory(User::class)->create($data);

        $response = $this->get('v1/user/' . $user->id, $this->createAuthHeader($this->user_admin))
            ->assertStatus(200)
            ->assertJsonFragment($data)
            ->decodeResponseJson();
    }

    /**
     * @test
     *
     * Test: POST /api/user.
     */
    public function testCreateUser()
    {
        $this->setUpUsers();
        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => \Hash::make('secret'),
        ];

        $response = $this->post('v1/user', $data, $this->createAuthHeader($this->user_admin));
        unset($data['password']);
        $json = $response->decodeResponseJson();
        $response
            ->assertStatus(201)
            ->assertJsonFragment($data);

        $data = [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'password' => \Hash::make('secret'),
        ];

        $response = $this->post('v1/user', $data, $this->createAuthHeader($this->user_regular));
        unset($data['password']);
        $json = $response->decodeResponseJson();
        $response->assertStatus(403);
    }

    /**
     * @test
     *
     * Test: PUT /api/user
     */
    public function testUpdateUser()
    {
        $this->setUpUsers();
        $user = factory(User::class)->create();
        $data = [
            'name' => 'Foo Updated',
            'suspended' => 1
        ];
        $response = $this->put('v1/user/' . $user->id, $data, $this->createAuthHeader($this->user_admin));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200)
            ->assertJsonFragment($data);
    }

    /**
     * @test
     *
     * Test: GET /api/user/roles.
     */
    public function testGetAllRoles()
    {
        $this->setUpUsers();
        $response = $this->get('v1/user/roles', $this->createAuthHeader($this->user_admin));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200);
        $this->assertEquals(Role::all()->count(), count($json['data']));;
    }

    /**
     * @test
     *
     * Test: POST /api/user/{user_id}/role/{role}
     */
    public function testAddUserRole()
    {
        $this->setUpUsers();
        $user = factory(User::class)->create();
        $role = Role::whereName('admin')->get()->first();

        $response = $this->post('v1/user/' . $user->id . '/role/' . $role->id, [], $this->createAuthHeader($this->user_admin));
        $json = $response->decodeResponseJson();
        $response->assertStatus(201)
            ->assertJsonFragment([
                'roles' => ['admin']
            ]);
    }
    /**
     * @test
     *
     * Test: DELETE /api/user/{user_id}/role/{role}
     */
    public function testRemoveUserRole()
    {
        /** @var User $user */
        $this->setUpUsers();
        $user = factory(User::class)->create();
        $role = Role::whereName('admin')->get()->first();
        $user->attachRole($role);

        $response = $this->delete('v1/user/' . $user->id . '/role/' . $role->id, [], $this->createAuthHeader($this->user_admin));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200)
            ->assertJsonFragment([
                'is_admin' => false
            ]);
    }

}
