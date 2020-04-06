<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\RkLaravelServiceProvider;
use Rockapps\RkLaravel\Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    function setUp(): void
    {
        parent::setUp(); // was missing

        $this->user = factory(User::class)->create();
    }
    /** @test */
    function a_post_has_a_title()
    {
        $post = factory(User::class)->create(['title' => 'Fake Title']);
        $this->assertEquals('Fake Title', $post->title);
    }
}
