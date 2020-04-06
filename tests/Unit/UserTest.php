<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    function setUp(): void
    {
        parent::setUp(); // was missing
    }

    /** @test */
    function user_create()
    {
        $post = factory(User::class)->create(['name' => 'John Doe', 'email' => 'jj@jj.com']);
        $this->assertEquals('John Doe', $post->name);
        $this->assertEquals('jj@jj.com', $post->email);
    }
    /** @test */
    function address_create()
    {
        $user = factory(User::class)->create();
        $post = factory(Address::class)->create([
            'related_type' => User::class,
            'related_id' => $user->id
        ]);

//        dd($post);

        dd($user->address->toArray());
        $this->assertGreaterThan(0, $post->id);
    }
    /** @test */
    function addresses_create()
    {
        $user = factory(User::class)->create();

        $user->addresses()->create(
            factory(Address::class)->raw([
            'related_type' => User::class,
            'related_id' => $user->id
            ])
        );
        $user->addresses()->create(
            factory(Address::class)->raw([
            'related_type' => User::class,
            'related_id' => $user->id
            ])
        );

        dd($user->addresses->toArray());
    }
}
