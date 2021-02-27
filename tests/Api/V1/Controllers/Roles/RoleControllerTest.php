<?php

namespace App\Functional\Api\V1\Controllers\User;

use App\Models\User;
use App\TestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Rockapps\RkLaravel\Models\Role;

class RoleControllerTest extends TestCase
{
    use DatabaseMigrations;
    /**
     * @test
     *
     * Test: PUT /api/admin/test.
     */
    public function testAdminRoute()
    {
        $this->setUpUsers();
        $response = $this->get('v1/admin/test', $this->createAuthHeader($this->user_admin, false));
        $json = $response->decodeResponseJson();
        $response->assertStatus(200)
            ->assertJsonFragment(['message'=>'Test Admin!']);
    }

    /**
     * @test
     *
     * Test: GET /api/admin/test.
     */
    public function testAdminRouteNotAuthorized()
    {
        $this->setUpUsers();
        $response = $this->get('v1/admin/test', $this->createAuthHeader($this->user_regular, false));
        $json = $response->decodeResponseJson();
        $response->assertStatus(403)
            ->assertJsonFragment(['message'=>'403 Forbidden']);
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
        $user->saveOrFail();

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
