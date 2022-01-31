<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\ConsoleLogTrait;

class UpdateIdeModel extends Command
{
use ConsoleLogTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:update-ide-models';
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
        if(!file_exists($filename)) $this->logException(new \Exception('Arquivo .env.local não encontrado'));

        $contents = file_get_contents($filename);

        $new_content1 = str_replace('DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite', $contents);
        $new_content2 = str_replace("DB_DATABASE=" . env('DB_DATABASE'), 'DB_DATABASE=:memory:', $new_content1);
        file_put_contents($filename, $new_content2);

        $this->logSuccess("Executando Migrate:fresh");
        $output = [];
        exec('php artisan migrate:fresh 2>&1', $output);
        dump($output);

        $this->logSuccess("Executando ide-helper:models -W");
        $output = [];
        exec('php artisan ide-helper:models -W 2>&1', $output);
        dump($output);

        file_put_contents($filename, $contents);

        return 0;
    }

}
