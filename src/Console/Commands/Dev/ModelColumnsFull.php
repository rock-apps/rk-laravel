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
    protected $signature = 'dev:model-columns-full {file?} {pacote?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export Model Columns With File';

    public function handle(): int
    {
        if (!config('database.connections.sqlitefile')) {
            $this->error('Conexão ao DB sqlitefile não configurada');
            return 1;
        }

        $file = './models.json';
        if (!file_exists($file)) {
            $file = $this->argument('file');
            if (!$file) {
                $file = $this->ask(
                    'Nome do arquivo json contendo os dados dos modelos. Ex.: ./models.json',
                    './models.json'
                );
            }

            if (!file_exists($file)) {
                $this->error("O arquivo $file não foi encontrado.");
                return 1;
            }
        }

        $pacote = $this->argument('pacote') ? 'pacote' : 'projeto';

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

        $this->log->info("Executando CLI migrate:fresh");
        $this->call('migrate:fresh', [
            '--database' => 'sqlitefile'
        ]);
//        exec('php artisan migrate:fresh --database=sqlitefile 2>&1', $output);

        foreach ($data as $datum) {
            $this->log->warn(
                "===> Executando CLI dev:model-columns {$datum['table']} {$datum['model_name_case']} n n n"
            );
            $this->call("dev:model-columns", [
                'table' => $datum['table'],
                'model_name_case' => $datum['model_name_case'],
                'pacote_projeto' => $pacote,
                'update_ide' => 'n',
                'show_log' => 'n',
                'migrate' => 'n',
            ]);
        }

        $this->log->info("Executando CLI dev:update-ide-models");
        $this->call('dev:update-ide-models');

        $this->log->info("Finalizado");
        return 0;
    }

}
