<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Config;
use Exception;
use Illuminate\Console\Command;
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
     * @throws Exception
     */
    public function handle()
    {
        if (!config('database.connections.sqlitefile')) {
            $this->error('Conexão ao DB sqlitefile não configurada');
            return 1;
        }

        $filename = '.env.local';
        if (!file_exists($filename)) {
            $this->error('Arquivo .env.local não encontrado');
            return 1;
        }

        # Define temporariamente a base para conexão
        Config::set('database.default', 'sqlitefile');
//        \Config::set('database.connections.sqlite.database', './db_dump.sqlite');

        $this->info("Executando Migrate:fresh");
        exec('php artisan migrate:fresh --database=sqlitefile 2>&1', $output);

        $this->info("Executando ide-helper:models -W");
        $this->call('ide-helper:models', ['--write' => true]);

        return 0;
    }

}
