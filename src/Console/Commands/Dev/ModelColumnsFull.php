<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Rockapps\RkLaravel\Traits\CustomLogTrait;

class ModelColumnsFull extends Command
{
    use CustomLogTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:model-columns-full {file?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export Model Columns With File';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $file = './models.json';
        if (!file_exists($file)) {
            $file = $this->argument('file');
            if (!$file) $file = $this->ask('Nome do arquivo json contendo os dados dos modelos. Ex.: ./models.json', './models.json');

            if (!file_exists($file)) {
                $this->error("O arquivo $file não foi encontrado.");
                return 1;
            }
        }

        $this->log_echo = true;
        $this->log_file = storage_path('/logs/model_columns/full_' . now()->format('Y-m-d-His') . '.log');
        file_put_contents($this->log_file, 'Início'); // Limpa o arquivo
        $this->initLog();

        $this->log->info("LOG File: $this->log_file");

        $data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);

        if (!count($data)) {
            $this->error("O arquivo $file não é um JSON válido.");
            return 1;
        }


        $this->log->info("Executando Migrate:fresh");
        $output = [];
        exec('php artisan migrate:fresh 2>&1', $output);
        dump($output);

        foreach ($data as $datum) {
            $this->log->warn("======================================= Executando {$datum['table']}");
            $this->call("dev:model-columns", [
                'table' => $datum['table'],
                'model_name_case' => $datum['model_name_case'],
                'model_name_low_case' => $datum['model_name_low_case'],
                'pacote_projeto' => 'projeto',
                'update_ide' => 'n'
            ]);
        }

        $this->log->info("Executando ide-helper:models -W");
        $output = [];
        exec('php artisan ide-helper:models -W 2>&1', $output);
        dump($output);

        return 0;
    }

}
