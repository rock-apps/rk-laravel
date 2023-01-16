<?php


namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\ObjectOption;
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

        $this->assertInstanceOf(ObjectOption::class, $object_option);
        $this->assertInstanceOf(ConfigOption::class, $object_option->configOption);
        $this->assertInstanceOf(Post::class, $object_option->object);
    }

    public function testObjectOptionSync(): void
    {
        $c1 = ConfigOption::factory();
        $c2 = ConfigOption::factory();
        $c3 = ConfigOption::factory();
        $post = Post::factory([]);

        ObjectOption::factory([
            'option_name' => 'tag',
            'config_option_id' => $c1->id,
            'object_type' => Post::class,
            'object_id' => $post->id
        ]);

        $post->syncObjectConfigOptions([$c2, $c3], 'tag');

        $this->assertEquals([2, 3], $post->objectOptions()->get()->pluck('id')->toArray());

        $this->assertInstanceOf(ConfigOption::class, $post->getConfigOptionByObjectOptionName('tag')->first());


        $this->assertFalse($post->hasAnyObjectConfigOptions([$c1]));
        $this->assertTrue($post->hasAnyObjectConfigOptions([$c1, $c2]));
        $this->assertFalse($post->hasAnyObjectConfigOptions([$c1, $c2], 'option'));
        $this->assertFalse($post->hasAllObjectConfigOptions([$c1, $c2]));
        $this->assertTrue($post->hasAllObjectConfigOptions([$c2, $c3]));
        $this->assertFalse($post->hasAllObjectConfigOptions([$c2, $c3], 'option'));

        $this->assertCount(0, Post::withAllObjectConfigOptions([$c1])->get());
        $this->assertCount(0, Post::withAnyObjectConfigOptions([$c1])->get());

        $this->assertCount(1, Post::withAnyObjectConfigOptions([$c2])->get());
        $this->assertCount(1, Post::withAnyObjectConfigOptions([$c1, $c2, $c3])->get());
        $this->assertCount(0, Post::withAnyObjectConfigOptions([$c1, $c2, $c3], 'option')->get());

        $this->assertCount(0, Post::withAllObjectConfigOptions([$c1])->get());
        $this->assertCount(1, Post::withAllObjectConfigOptions([$c2])->get());
        $this->assertCount(1, Post::withAllObjectConfigOptions([$c2, $c3])->get());
        $this->assertCount(0, Post::withAllObjectConfigOptions([$c2, $c3], 'option')->get());
    }

}

