<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Helpers\Convertions;
use Rockapps\RkLaravel\Traits\CustomLogTrait;

class ModelColumns extends Command
{
    use CustomLogTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:model-columns {table?} {model_name_case?} {model_name_low_case?} {pacote_projeto?} {update_ide?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export Model Columns';

    private ?string $table = '';
    private ?string $model_name_case = '';
    private ?string $model_name_low_case = '';
    private bool $is_package = false;
    private bool $update_ide = false;
    private Collection $request_save_rules;
    private Collection $request_save_docs;
    private Collection $request_save_page_component;
    private Collection $request_index_docs;
    private Collection $request_index_page_table_column;
    private Collection $model_fillable;
    private Collection $model_filter;
    private Collection $model_rules;
    private Collection $model_cast;
    private Collection $model_transfomer;
    private Collection $factory;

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
     * @return int
     * @throws \Exception
     */
    public function handle()
    {
        \Artisan::call('migrate:fresh');

        $this->table = $this->argument('table');

        if (!$this->table) {
            $tables = [];
            foreach (\Schema::getConnection()->getDoctrineSchemaManager()->listTables() as $table_item)
                $tables[] = $table_item->getName();

            $this->table = $this->choice('Escolha uma tabela', $tables);
        }

        $this->model_name_case = $this->argument('model_name_case');
        if (!$this->model_name_case) $this->model_name_case = $this->ask('Nome do modelo no singular com case. Ex.: Project, UserRole');

        $this->model_name_low_case = $this->argument('model_name_low_case');
        if (!$this->model_name_low_case) $this->model_name_low_case = $this->ask('Nome do modelo no singular com low case. Ex.: project, user_role');

        $pacote_projeto = $this->argument('pacote_projeto');
        if (!$pacote_projeto) $pacote_projeto = $this->choice('A criação é para o pacote ou projeto?', ['projeto', 'pacote'], 'projeto');
        $this->is_package = $pacote_projeto === 'pacote';

        $update_ide = $this->argument('update_ide');
        if (!$update_ide) $update_ide = $this->choice('A criação é para o pacote ou projeto?', ['s', 'n'], 's');
        $this->update_ide = $update_ide === 's';


        // Inicia o logger
        $this->log_echo = true;
        $this->log_file = storage_path('/logs/model_columns/' . "$this->table.log");
        file_put_contents($this->log_file, 'Início'); // Limpa o arquivo
        $this->initLog();

        $this->log->info("LOG File: $this->log_file");

        $columns = \Schema::getConnection()->getDoctrineSchemaManager()->listTableColumns($this->table);

        $this->request_save_rules = collect([]);
        $this->request_save_docs = collect([]);
        $this->request_save_page_component = collect([]);
        $this->request_index_docs = collect([]);
        $this->request_index_page_table_column = collect([]);
        $this->model_fillable = collect([]);
        $this->model_filter = collect([]);
        $this->model_rules = collect([]);
        $this->model_cast = collect([]);
        $this->model_transfomer = collect([]);
        $this->factory = collect([]);
        foreach ($columns as $column) {
            $cast = null;
            $faker = null;
            $rule = null;
            switch (get_class($column->getType())) {
                case \Doctrine\DBAL\Types\DateTimeType::class:
                case \Doctrine\DBAL\Types\DateType::class:
                    $type = 'date';
                    $rule = 'date';
                    $faker = '$faker->dateTimeBetween(\'2000-01-01\',\'2022-01-01\')->format(\'Y-m-d\')';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnDate('{$column->getName()}', '{$column->getName()}', 'DD/MM/YY HH:mm')";
                    $this->request_save_page_component[$column->getName()] = "Date::createDate('{$column->getName()}','{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\FloatType::class:
                    $cast = 'float';
                    $type = 'numeric';
                    $rule = 'numeric';
                    $faker = '$faker->randomFloat(null,0,10000)';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $this->request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\IntegerType::class:
                case \Doctrine\DBAL\Types\SmallIntType::class:
                case \Doctrine\DBAL\Types\BigIntType::class:
                    $type = 'numeric';
                    $cast = 'int';
                    $rule = 'numeric';
                    $faker = '$faker->numberBetween(0,10000)';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 0)";
                    $this->request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',0,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\DecimalType::class:
                    $type = 'numeric';
                    $cast = 'float';
                    $rule = 'numeric';
                    $faker = '$faker->randomFloat(2,0,10000)';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $this->request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\ArrayType::class:
                    $type = 'array';
                    $cast = 'array';
                    $rule = 'array';
                    break;
                case \Doctrine\DBAL\Types\BooleanType::class:
                    $type = 'bool';
                    $cast = 'bool';
                    $rule = 'bool';
                    $faker = '$faker->boolean()';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnBool('{$column->getName()}', '{$column->getName()}')";
                    $this->request_save_page_component[$column->getName()] = "Switche::create('{$column->getName()}','{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\StringType::class:
                default:
                    $type = 'string';
                    // Não há $rule pois trava o save para string. E envios de números são rejeitados
                    $faker = '$faker->words(3,true)';
                    $this->request_index_page_table_column[$column->getName()] = "->addColumnString('{$column->getName()}', '{$column->getName()}')";
                    $this->request_save_page_component[$column->getName()] = "Input::createString('{$column->getName()}','{$column->getName()}'),";
                    break;
            }

            $cast ? ($this->model_cast[$column->getName()] = $cast) : null;
            $this->model_fillable[] = $column->getName();
            $this->model_rules[$column->getName()] = ($column->getNotnull() ? 'required' : 'nullable') . ($rule ? "|$rule" : null);
            $this->request_save_rules[$column->getName()] = "nullable" . ($rule ? "|$rule" : null);
            $this->request_save_docs[$column->getName()] = " * @bodyParam {$column->getName()} $type";
            $this->request_index_docs[$column->getName()] = " * @queryParam {$column->getName()} $type";
            $this->model_transfomer[$column->getName()] = $type;
            $this->model_filter[$column->getName()] = $type;
            $this->factory[$column->getName()] = $faker;
        }

        $this->buildModelCast();
        $this->log->warn('-----------------------------------------------');
        $this->buildModelFillable();
        $this->log->warn('-----------------------------------------------');
        $this->buildModelRules();
        $this->log->warn('-----------------------------------------------');
        $this->buildModelTransformer();
        $this->log->warn('-----------------------------------------------');
        $this->buildModelFilter();
        $this->log->warn('-----------------------------------------------');
        $this->buildModelFactory();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestSaveBlock();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestSaveRules();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestSavePageComponents();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestIndexBlock();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestIndexRules();
        $this->log->warn('-----------------------------------------------');
        $this->buildRequestIndexPageComponents();

        if ($this->update_ide) {
            $this->call('dev:update-ide-models');
        }

        return 0;
    }

    private function buildModelCast(): void
    {
        $this->log->info('Model Cast');
        $data = PHP_EOL;
        foreach ($this->model_cast as $column => $cast) {
            $line = "\t\t'$column' => '$cast'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Models/$this->model_name_case.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-CASTS-START ######', '###### REPLACE-CASTS-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function getFilePath($path): string
    {
        if ($this->is_package) $p = base_path(str_replace('//', '/', '/src/' . $path));
        $p = app_path($path);
        if (!file_exists($p)) die("O arquivo $p não existe");
        return $p;
    }

    private function buildModelFillable(): void
    {
        $this->log->info('Model Fillable');
        $data = PHP_EOL;
        foreach ($this->model_fillable as $column) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $line = "\t\t'$column'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Models/$this->model_name_case.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-FILLABLE-START ######', '###### REPLACE-FILLABLE-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildModelRules(): void
    {
        $this->log->info('Model Rules');
        $data = PHP_EOL;
        foreach ($this->model_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Models/$this->model_name_case.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-RULES-START ######', '###### REPLACE-RULES-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildModelTransformer(): void
    {
        $this->log->info('Model Transformer');
        $this->model_transfomer['medias'] = '$this->transformMedias($' . $this->model_name_low_case . "),";
        $data = PHP_EOL;
        foreach ($this->model_transfomer as $column => $type) {
            $line = "\t\t";
            if ($type === 'date') {
                $line .= "'$column' => " . '(string) $' . $this->model_name_low_case . "->$column," . PHP_EOL;
            } else if ($column === 'medias') {
                $line .= "'$column' => $type" . PHP_EOL;
            } else {
                $line .= "'$column' => " . '$' . $this->model_name_low_case . "->$column," . PHP_EOL;
            }
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Transformers/{$this->model_name_case}Transformer.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-TRANSFORMER-START ######', '###### REPLACE-TRANSFORMER-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildModelFilter(): void
    {
        $this->log->info('Model Filter');
        $data = PHP_EOL;

        $has_status_string = false;
        foreach ($this->model_transfomer as $column => $type) {
            if ($column === 'status') $has_status_string = true;
        }
        foreach ($this->model_transfomer as $column => $type) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;

            // Condição somente para casos onde já exista o status id com string e int (config Option)
            if ($has_status_string && $column === 'status_id') {
                $function_name = 'statusId';
            } else {
                $function_name = Str::camel(str_replace('_id', '', $column));
            }


            switch ($type) {
                case 'date':
                    $function = "\tpublic function $function_name(\$value){return \$this->whereDate('$column', \$value); }";
                    break;
                case 'string':
                    if (Str::contains($column, '_type')) {
                        // Quando a função for um morph, não pode haver like
                        $function = "\tpublic function $function_name(\$value){return \$this->where('$column', \$value); }";
                    } else {
                        $function = "\tpublic function $function_name(\$value){return \$this->whereLike('$column', \$value); }";
                    }
                    break;
                case 'numeric':
                    $function = "\tpublic function $function_name(\$value){return \$this->where('$column', \$value); }";
                    break;
                case 'bool':
                    $function = "\tpublic function $function_name(\$value){return \$this->whereBool('$column', \$value); }";
                    break;
                default:
                    $function = null;
            }

            if ($function) {
                $data .= $function . PHP_EOL;
                file_put_contents($this->log_file, $function . PHP_EOL, FILE_APPEND | LOCK_EX);
            }

        }
        $data .= "\t";
        $file = $this->getFilePath("ModelFilters/{$this->model_name_case}Filter.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-FILTERS-START ######', '###### REPLACE-FILTERS-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildModelFactory(): void
    {
        $this->log->info('Factory');
        $data = PHP_EOL;
        foreach ($this->factory as $column => $faker) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $line = "\t\t'$column' => $faker," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = database_path("factories/{$this->model_name_case}Factory.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-FACTORY-START ######', '###### REPLACE-FACTORY-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildRequestSaveBlock(): void
    {
        $this->log->info('Request Save Doc Block');
        $data = PHP_EOL;
        $this->request_save_docs['medias_upload'] = ' * @bodyParam medias_upload nullable';
        foreach ($this->request_save_docs as $column => $line) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $data .= $line . PHP_EOL;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
        $data .= " * ";
        $file = $this->getFilePath("Api/{$this->model_name_case}/{$this->model_name_case}SaveRequest.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-SAVE-REQUEST-ANOTATION-START ######', '###### REPLACE-SAVE-REQUEST-ANOTATION-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildRequestSaveRules(): void
    {
        $this->log->info('Request Save Rules');
        $data = PHP_EOL;
        $this->request_save_rules['medias_upload'] = "nullable|array";
        foreach ($this->request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Api/{$this->model_name_case}/{$this->model_name_case}SaveRequest.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-SAVE-REQUEST-RULES-START ######', '###### REPLACE-SAVE-REQUEST-RULES-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildRequestSavePageComponents(): void
    {
        $this->log->info('Request Save Page Components');
        foreach ($this->request_save_page_component as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "\t\t$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

    }

    private function buildRequestIndexBlock(): void
    {
        $this->log->info('Request Index Doc Block');
        $data = PHP_EOL;
        foreach ($this->request_index_docs as $column => $line) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            $data .= $line . PHP_EOL;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
        $data .= " * ";
        $file = $this->getFilePath("Api/{$this->model_name_case}/{$this->model_name_case}IndexRequest.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-INDEX-REQUEST-ANOTATION-START ######', '###### REPLACE-INDEX-REQUEST-ANOTATION-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildRequestIndexRules(): void
    {
        $this->log->info('Request Index Rules');
        $data = PHP_EOL;
        $this->request_save_rules['medias_upload'] = "nullable|array";
        foreach ($this->request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";
        $file = $this->getFilePath("Api/{$this->model_name_case}/{$this->model_name_case}IndexRequest.php");
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, '###### REPLACE-INDEX-REQUEST-RULES-START ######', '###### REPLACE-INDEX-REQUEST-RULES-END ######', $data);
        file_put_contents($file, $file_data);
    }

    private function buildRequestIndexPageComponents(): void
    {
        $this->log->info('Request Index Page Table Columns');
        foreach ($this->request_index_page_table_column as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "\t\t$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

    }
}
