<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\Models\Customer;
use Rockapps\RkLaravel\Tests\Models\Post;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class RatingUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    function rating()
    {
        /** @var Post $post1 */
        /** @var Post $post2 */
        $post1 = \factory(Post::class)->create();
        $post2 = \factory(Post::class)->create();

        /** @var Customer $customer1 */
        /** @var Customer $customer2 */
        $customer1 = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();

        $customer1->rate($post1, 4);
        $customer2->rate($post1, 1);
        $this->assertEquals(2.5, $post1->ratingsAvg());
        $this->assertEquals(2, $post1->ratingsCount());

        $customer1->rate($post2, 5);
        $this->assertEquals(2, $customer1->rated()->count());

        $this->assertTrue($customer1->isRated($post1));
        $this->assertFalse($customer2->isRated($post2));
    }

    /** @test */
    function voting()
    {
        /** @var Post $post1 */
        /** @var Post $post2 */
        $post1 = \factory(Post::class)->create();
        $post2 = \factory(Post::class)->create();

        /** @var Customer $customer1 */
        /** @var Customer $customer2 */
        $customer1 = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();

        $customer1->upVote($post1);
        $customer2->upVote($post1);
        $customer2->downVote($post1);
        $this->assertEquals(2, $post1->totalVotesCount());
        $this->assertEquals(1, $post1->upVotesCount());
        $this->assertEquals(1, $post1->downVotesCount());

        $customer1->upVote($post2);
        $this->assertEquals(2, $customer1->upVoted()->count());
    }

    /** @test */
    function likes()
    {
        /** @var Post $post1 */
        /** @var Post $post2 */
        $post1 = \factory(Post::class)->create();
        $post2 = \factory(Post::class)->create();

        /** @var Customer $customer1 */
        /** @var Customer $customer2 */
        $customer1 = \factory(Customer::class)->create();
        $customer2 = \factory(Customer::class)->create();

        $customer1->like($post1);
        $customer2->like($post1);
        $this->assertEquals(2, $post1->likesCount());
        $this->assertEquals(0, $post1->dislikesCount());
        $customer2->dislike($post1);
        $this->assertEquals(2, $post1->likesDislikesCount());
        $this->assertEquals(1, $post1->dislikesCount());
        $this->assertEquals(1, $post1->likesCount());

        $customer1->upVote($post2);
        $this->assertEquals(2, $customer1->liked()->count());
        $this->assertEquals(1, $customer2->disliked()->count());
    }
}
