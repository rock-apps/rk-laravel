<?php

namespace Rockapps\RkLaravel\Tests\Api\ACL;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\RequestTestCase;

class UserLastAccessUpdateJobTest extends RequestTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user_admin;
    /* @var \Illuminate\Database\Eloquent\Model|User */
    public $user_user;
    /** @var \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model|object|Role|null */
    public $role;

    public function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();
        $this->role = Role::whereName(Constants::ROLE_ADMIN)->first();
        $this->user_admin = factory(User::class)->create(['email' => 'test@email.com', 'password' => '123456']);
        $this->user_admin->attachRole($this->role);
    }

    public function testUseRLastAccess(): void
    {
        $this->user_admin->last_access_at = now()->subDays(2);
        $this->user_admin->save();
        $this->assertGreaterThan(60 * 23, $this->user_admin->last_access_at->diffInSeconds());

        $this->callIndexByUri($this->user_admin, 200, "v1/test/user-last-access");

        $this->user_admin->refresh();
        $this->assertLessThanOrEqual(3, $this->user_admin->last_access_at->diffInSeconds());
    }


}
