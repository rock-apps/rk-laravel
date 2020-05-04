<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Post;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class CommentUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function comment_create()
    {
        /** @var Customer $customer */
        /** @var Customer $customer2 */
        /** @var Post $post */
        $customer = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();
        $post = \factory(Post::class)->create();

        $comment = $customer->comment($post, 'Bom post');
        $this->assertDatabaseHas('comments', [
            'commentable_type' => \get_class($post),
            'commentable_id' => $post->id,
            'commenter_type' => \get_class($customer),
            'commenter_id' => $customer->id,
        ]);
        $customer->comment($post, 'Bom post 2');
        $this->assertEquals(2, $customer->comments()->count());


        $this->assertEquals($comment->commentable->id, $post->id);
        $this->assertEquals($comment->commenter->id, $customer->id);

        $this->assertTrue($post->isCommentedBy($customer));
        $this->assertFalse($post->isCommentedBy($customer2));
    }
    /** @test */
    function comment_create_on_comments()
    {
        /** @var Customer $customer */
        /** @var Customer $customer2 */
        /** @var Post $post */
        $customer = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();
        $post = \factory(Post::class)->create();

        $comment = $customer->comment($post, 'Bom post');

        $comment2 = $customer2->comment($comment, 'Réplica!');
        $comment3 = $customer->comment($comment2, 'Tréplica!');

        $this->assertEquals(2,$customer->comments()->count());
        $this->assertEquals(1,$customer2->comments()->count());


    }
    /** @test */
    function comment_like()
    {
        /** @var Post $post */
        $post = \factory(Post::class)->create();
        /** @var Customer $customer */
        $customer = \factory(Customer::class)->create();

        $comment = $customer->comment($post, 'Bom post');

        $this->assertEquals(0, $comment->likesCount());
        $customer->like($comment);
        $this->assertEquals(1, $comment->likesCount());

    }
}
