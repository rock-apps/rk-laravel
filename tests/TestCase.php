<?php

namespace Rockapps\RkLaravel\Tests;

use Rockapps\RkLaravel\RkLaravelServiceProvider;

class TestCase extends \Orchestra\Testbench\TestCase
{

    protected function getPackageProviders($app)
    {
        return [RkLaravelServiceProvider::class];
    }
    public function getEnvironmentSetUp($app)
    {
        // import the CreatePostsTable class from the migration
        include_once __DIR__ . '/../database/migrations/create_users_table.php.stub';

        // run the up() method of that migration class
        (new \CreateUsersTable)->up();
    }
}
