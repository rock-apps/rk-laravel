<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Events\ModelBase\ModelCreated;
use Rockapps\RkLaravel\Events\ModelBase\ModelDeleted;
use Rockapps\RkLaravel\Events\ModelBase\ModelUpdated;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class ModelEventUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testModelUpdated():void
    {
        $this->expectsEvents([
            ModelCreated::class,
            ModelUpdated::class,
            ModelDeleted::class,
        ]);

        Post::$SEND_CREATED_EVENT = true;
        Post::$SEND_UPDATED_EVENT = true;
        Post::$SEND_DELETED_EVENT = true;
        $post = Post::factory([]);

        $post->title = 'teste';
        $post->save();
        $post->delete();

        $this->assertDatabaseHas('posts',[
           'id'=>$post->id
        ]);


    }

    public function testUserUpdated():void
    {
        $this->expectsEvents([
            ModelCreated::class,
            ModelUpdated::class,
        ]);

        User::$SEND_CREATED_EVENT = true;
        User::$SEND_UPDATED_EVENT = true;
        $user = User::factory([]);

        $user->name = 'teste';
        $this->assertTrue($user->save());

    }
}
