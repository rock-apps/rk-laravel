<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\Models\Post;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class CategoryUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function category_create_one()
    {
        $category = factory(Category::class)->create(['model_type' => Post::class]);
        /** @var Post $post */
        $post = factory(Post::class)->create();
        $post->syncCategories(collect($category));

        $this->assertEquals(1, $post->categories->count());

        $category2 = factory(Category::class)->create(['model_type' => Post::class]);
        $post->attachCategories($category2);
        $post->refresh();
        $this->assertEquals(2, $post->categories->count());


        $category3 = factory(Category::class)->create(['model_type' => Post::class]);
        $post->syncCategories($category3);
        $post->refresh();
        $this->assertEquals(1, $post->categories->count());

        $category3 = factory(Category::class)->create(['model_type' => Post::class]);
        $post->syncCategories([$category2->id, $category3->id]);
        $post->refresh();
        $this->assertEquals(2, $post->categories->count());

        $post->attachCategories([$category3->id]);
        $post->refresh();
        $this->assertEquals(2, $post->categories->count());
    }

    /** @test */
    function category_fail_to_add_from_another_model()
    {
        $category = factory(Category::class)->create(['model_type' => User::class]);
        /** @var Post $post */
        $post = factory(Post::class)->create();

        try {
            $post->attachCategories(collect($category));
        } catch (\Exception $exception) {
            $this->assertInstanceOf(ResourceException::class, $exception);
        }
        try {
            $post->attachCategories($category->id);
        } catch (\Exception $exception) {
            $this->assertInstanceOf(ResourceException::class, $exception);
        }
        $post->refresh();
        $this->assertEquals(0, $post->categories->count());

        $category = factory(Category::class)->create(['model_type' => Post::class]);
        $category2 = factory(Category::class)->create(['model_type' => Post::class]);
        $category3 = factory(Category::class)->create(['model_type' => Post::class]);
        $this->assertEquals(0, $post->categories->count());
        $post->attachCategories($category->id);
        $post->refresh();
        $this->assertEquals(1, $post->categories->count());
        $post->attachCategories($category2->id);
        $post->refresh();
        $this->assertEquals(2, $post->categories->count());
        $post->attachCategories(collect([$category3->id]));
        $post->refresh();
        $this->assertEquals(3, $post->categories->count());
        dump($post->categories->toArray());

    }

}
