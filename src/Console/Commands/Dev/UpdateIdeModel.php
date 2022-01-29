<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Models\User;

class UpdateIdeModel extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:update-models';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Models Properties';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     * @throws \Exception
     */
    public function handle()
    {
        $filename = '.env.local';
        $contents = file_get_contents($filename);

        $new_content1 = str_replace('DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite', $contents);
        $new_content2 = str_replace("DB_DATABASE=" . env('DB_DATABASE'), 'DB_DATABASE=:memory:', $new_content1);
        file_put_contents($filename, $new_content2);

        echo "Migrate:fresh\n";
        $output = [];
        exec('php artisan migrate:fresh 2>&1', $output);
        dump($output);

        echo "ide-helper:models -W\n";
        $output = [];
        exec('php artisan ide-helper:models -W 2>&1', $output);
        dump($output);

        file_put_contents($filename, $contents);

        return 0;
    }

}
