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
        if(!file_exists($filename)) {
            $this->logError('Arquivo .env.local não encontrado');
            return 1;
        }

        if(env('DB_CONNECTION')!=='sqlite' || env('DB_DATABASE')!=='db_dump.sqlite') {
            $this->logError('É necessário adicionar as variáveis no aquivo .env.local');
            dump(["DB_CONNECTION=sqlite\nDB_DATABASE=db_dump.sqlite"]);
            return 1;
        }

        /*
         * Tive que remover pois os comandos não estavam sendo executados com a variáveis novas
         * Tentei remover o cache na mão, etc. Não adiantou.
         */
//        $original_contents = file_get_contents($filename);
//        file_put_contents($filename, PHP_EOL.'DB_CONNECTION=sqlite' . PHP_EOL, FILE_APPEND | LOCK_EX);
//        file_put_contents($filename, 'DB_DATABASE=db_dump.sqlite' . PHP_EOL, FILE_APPEND | LOCK_EX);

        $this->logSuccess("Executando Migrate:fresh");
        $output = [];
        exec('php artisan migrate:fresh 2>&1', $output);
        dump($output);

        $this->logSuccess("Executando ide-helper:models -W");
        $output = [];
        exec('php artisan ide-helper:models -W 2>&1', $output);
        dump($output);

//        file_put_contents($filename, $original_contents);

        return 0;
    }

}
