<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class UserUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function test_user_create():void
    {

        $user = User::factory([
            'name' => 'John Doe',
            'email' => 'jj@jj.com'
        ]);

        $this->assertEquals('John Doe', $user->name);
        $this->assertEquals('jj@jj.com', $user->email);

        $this->assertDatabaseHas('users',[
           'id'=>$user->id
        ]);


    }
}
