<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Config;
use Exception;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Traits\ConsoleLogTrait;

class Seed extends Command
{
    use ConsoleLogTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:seed';
    protected $description = 'Seed database';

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
        $this->line('Iniciando processo de seed');

        $files = [];
        foreach (glob(database_path('seeds/*')) as $item) {
            $elements = explode('/',$item);
            $files[] = str_replace('.php','',$elements[count($elements)-1]);
        }

        $file = $this->choice('Qual seeder deseja executar?',$files);

        $this->info('Executando '.$file);

        $start = now();
        (new $file)->run();

        $this->info("Duração total: ". now()->diffInSeconds($start)." segundos");

        $this->info('Finalizado.');
        return 0;
    }
}
