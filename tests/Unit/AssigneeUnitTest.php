<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\Assignee;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class AssigneeUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testAssignee(): void
    {
        $post = Post::factory();
        $u = User::factory();

        $assignee = Assignee::factory([
            'assignee_type' => get_class($u),
            'assignee_id' => $u->id,
            'object_type' => get_class($post),
            'object_id' => $post->id,
            'can_read' => true,
            'can_write' => true,
        ]);

        $this->assertInstanceOf(Assignee::class, $assignee);
        $this->assertInstanceOf(User::class, $assignee->assignee);
        $this->assertInstanceOf(Post::class, $assignee->object);
    }

    public function testPostAssignee(): void
    {
        $uuser_rejected = User::factory();
        $uuser_assignee = User::factory();
        $post = Post::factory([]);

        $this->assertInstanceOf(Assignee::class, $post->addAssignee($uuser_assignee));

        $post->refresh();

        $this->assertTrue($post->canRead($uuser_assignee));
        $this->assertFalse($post->canRead($uuser_rejected, false));

    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
        (new \RkConfigOptionTableSeeder())->run();
    }
}

