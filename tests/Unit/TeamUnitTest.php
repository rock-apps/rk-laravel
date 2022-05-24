<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Rockapps\RkLaravel\Models\Team;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class TeamUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testTeam(): void
    {
        $team = Team::factory([
            'slug' => 'chave A',
            'name' => 'Chave A',
            'active' => true,
            'color' => '#fff',
            'back_color' => '#000',
        ]);

        $this->assertInstanceOf(Team::class, $team);

        $user = User::factory();
        $team->users()->attach($user->id);
        $user2 = User::factory();
        $team->users()->attach($user2->id);

        $this->assertInstanceOf(User::class, $team->users()->first());
        $this->assertEquals($user->id, $team->users[0]->id);
        $this->assertInstanceOf(Team::class, $user->teams()->first());
        $this->assertEquals($team->id, $user->teams[0]->id);

        $this->assertEquals(2, $team->users()->count());

        $team->users()->sync([$user->id]);
        $this->assertEquals(1, $team->users()->count());
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
    }
}

