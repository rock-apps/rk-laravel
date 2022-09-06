<?php


namespace Rockapps\RkLaravel\Tests\Unit;

use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\ObjectOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class ObjectOptionUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testObjectOption(): void
    {
        $c = ConfigOption::factory();
        $post = Post::factory();

        $object_option = ObjectOption::factory([
            'config_option_id' => $c->id,
            'object_type' => Post::class,
            'object_id' => $post->id
       ]);

        $this->assertInstanceOf( ObjectOption::class, $object_option);
        $this->assertInstanceOf( ConfigOption::class, $object_option->configOption);
        $this->assertInstanceOf( Post::class, $object_option->object);
    }

}

