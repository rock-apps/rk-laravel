<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    function user_create()
    {
        $post = factory(User::class)->create(['name' => 'John Doe', 'email' => 'jj@jj.com']);
        $this->assertEquals('John Doe', $post->name);
        $this->assertEquals('jj@jj.com', $post->email);
    }
}
