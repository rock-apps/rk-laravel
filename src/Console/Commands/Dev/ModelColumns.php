<?php
/** @noinspection ALL */

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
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
    protected $signature = 'dev:model-columns {table?} {model_name_case?} {pacote_projeto?} {update_ide?} {show_log?} {migrate?} {database?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export Model Columns';

    private ?string $database = 'sqlitefile';
    private ?string $table = '';
    private ?string $model_name_case = '';
    private ?string $model_name_low_case = '';
    private bool $is_package = false;
    private bool $update_ide = false;
    private bool $migrate = true;
    private Collection $request_save_rules;
    private Collection $request_save_docs;
    private Collection $request_save_page_component;
    private Collection $request_index_docs;
    private Collection $request_index_page_table_column;
    private Collection $model_fillable;
    private Collection $model_filter;
    private Collection $model_rules;
    private Collection $model_dates;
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
        $this->processArguments();

        $this->log_echo = true;
        $this->log_file = storage_path('/logs/model_columns/' . "$this->table.log");
        file_put_contents($this->log_file, 'Início'); // Limpa o arquivo
        $this->initLog();
        $this->log->info("LOG File: $this->log_file");

        $this->processColumns();

        $this->buildModelCast();
        $this->buildModelFillable();
        $this->buildModelRules();
        $this->buildModelDates();
        $this->buildModelTransformer();
        $this->buildModelFilter();
        $this->buildModelFactory();
        $this->buildRequestSaveBlock();
        $this->buildRequestSaveRules();
        $this->buildRequestSavePageComponents();
        $this->buildRequestIndexBlock();
        $this->buildRequestIndexRules();
        $this->buildRequestIndexPageComponents();

        if ($this->update_ide) {
            $this->call('dev:update-ide-models');
        }

        return 0;
    }

    private function processArguments(): void
    {
        $database = $this->argument('database');
        if (!$database) {
            $database = $this->choice('Escolha a base de dados', ['sqlitefile', 'mysql'], 'sqlitefile');
        }

        if ($database === 'sqlitefile' && !config('database.connections.sqlitefile')) {
            $this->error('Conexão ao DB sqlitefile não configurada');
            throw new ResourceException('Falha');
        }
        $this->database = $database;

        $migrate = $this->argument('migrate');
        if (!$migrate) {
            $migrate = $this->choice('Executar migrate ao iniciar?', ['s', 'n'], 's');
        }
        $this->migrate = $migrate === 's';
        if ($this->migrate) {
            \Artisan::call('migrate:fresh --database=sqlitefile');
        }

        $this->table = $this->argument('table');
        if (!$this->table) {
            $tables = [];
            foreach (
                \Schema::connection('sqlitefile')->getConnection()->getDoctrineSchemaManager()->listTables(
                ) as $table_item
            ) {
                $tables[] = $table_item->getName();
            }

            $this->table = $this->choice('Escolha uma tabela', $tables);
        }

        $this->model_name_case = $this->argument('model_name_case');
        if (!$this->model_name_case) {
            $this->model_name_case = $this->ask('Nome do modelo no singular com case. Ex.: Project, UserRole');
        }
        $this->model_name_low_case = Str::snake($this->model_name_case);

        $pacote_projeto = $this->argument('pacote_projeto');
        if (!$pacote_projeto) {
            $pacote_projeto = $this->choice('A criação é para o pacote ou projeto?', ['projeto', 'pacote'], 'projeto');
        }
        $this->is_package = $pacote_projeto === 'pacote';

        $update_ide = $this->argument('update_ide');
        if (!$update_ide) {
            $update_ide = $this->choice('Atualizar models ide?', ['s', 'n'], 's');
        }
        $this->update_ide = $update_ide === 's';
    }

    private function processColumns(): void
    {
        $columns = \Schema::connection($this->database)->getConnection()->getDoctrineSchemaManager()->listTableColumns(
            $this->table
        );
        $columns = collect($columns)->sortBy(function ($column) {
            return $column->getName();
        });

        $this->request_save_rules = collect([]);
        $this->request_save_docs = collect([]);
        $this->request_save_page_component = collect([]);
        $this->request_index_docs = collect([]);
        $this->request_index_page_table_column = collect([]);
        $this->model_fillable = collect([]);
        $this->model_filter = collect([]);
        $this->model_rules = collect([]);
        $this->model_cast = collect([]);
        $this->model_dates = collect([]);
        $this->model_transfomer = collect([]);
        $this->factory = collect([]);



        foreach ($columns as $column) {

            /** @var \Doctrine\DBAL\Schema\Column $column */


            $cast = null;
            $faker = null;
            $rule = null;
            switch (get_class($column->getType())) {
                case \Doctrine\DBAL\Types\DateType::class:
                    $type = 'date';
                    $rule = 'date';
                    $faker = '$faker->dateTimeBetween(\'2000-01-01\',\'2022-01-01\')->format(\'Y-m-d\')';
                    $this->request_index_page_table_column[$column->getName()] =
                        "->addColumnDate('{$column->getName()}', '{$column->getName()}', 'DD/MM/YY')";
                    $this->request_save_page_component[$column->getName()] =
                        "Date::createDate('{$column->getName()}','{$column->getName()}'),";
                    $this->model_dates[] = $column->getName();
                    break;
                case \Doctrine\DBAL\Types\DateTimeType::class:

                    $type = 'date';
                    $rule = 'date';
                    $faker = '$faker->dateTimeBetween(\'2000-01-01 00:00:00\',\'2022-01-01 23:59:00\')->format(\'Y-m-d H:i:s\')';
                    $this->request_index_page_table_column[$column->getName()] =
                        "->addColumnDate('{$column->getName()}', '{$column->getName()}', 'DD/MM/YY HH:mm')";
                    $this->request_save_page_component[$column->getName()] =
                        "Date::createDateTime('{$column->getName()}','{$column->getName()}'),";
                    $this->model_dates[] = $column->getName();
                    break;

                case \Doctrine\DBAL\Types\DecimalType::class:
//                    $cast = 'decimal:' . ($column->getScale() ? $column->getScale() : 2);
                    $type = 'numeric';
                    $cast = 'float';
                    $rule = 'numeric';
                    $faker = '$faker->randomFloat(2,0,10000)';
                    $this->request_index_page_table_column[$column->getName(
                    )] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $this->request_save_page_component[$column->getName(
                    )] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\FloatType::class:
                    $cast = 'float';
                    $type = 'numeric';
                    $rule = 'numeric';
                    $faker = '$faker->randomFloat(null,0,10000)';
                    $this->request_index_page_table_column[$column->getName(
                    )] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $this->request_save_page_component[$column->getName(
                    )] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\IntegerType::class:
                case \Doctrine\DBAL\Types\SmallIntType::class:
                case \Doctrine\DBAL\Types\BigIntType::class:
                    $type = 'numeric';
                    $cast = 'int';
                    $rule = 'numeric';
                    if (Str::contains($column->getName(), '_id')) {
                        $faker = 'null';
                    } else {
                        $faker = '$faker->numberBetween(0,10000)';
                    }
                    $this->request_index_page_table_column[$column->getName(
                    )] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 0)";
                    $this->request_save_page_component[$column->getName(
                    )] = "Number::createNumber('{$column->getName()}',0,'{$column->getName()}'),";
                    break;

                case \Doctrine\DBAL\Types\ArrayType::class:
                case \Doctrine\DBAL\Types\JsonType::class:
                    // O Laravel cria esse campo como longText. Ver se no laravel 9 isso tb acontece ou cria como json mesmo
                    $type = 'array';
                    $cast = 'array';
//                    $rule = 'array';
                    $faker = '[]';
                    break;
                case \Doctrine\DBAL\Types\BooleanType::class:
                    $type = 'bool';
                    $cast = 'bool';
                    $rule = 'bool';
                    $faker = '$faker->boolean()';
                    $this->request_index_page_table_column[$column->getName(
                    )] = "->addColumnBool('{$column->getName()}', '{$column->getName()}')";
                    $this->request_save_page_component[$column->getName(
                    )] = "Switche::create('{$column->getName()}','{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\StringType::class:
                    $default = \Illuminate\Database\Schema\MySqlBuilder::$defaultStringLength;
                    $rule = 'max:' . ($column->getLength() ? $column->getLength() : $default);

                default:
                    $type = 'string';
                    // Não há $rule pois trava o save para string. E envios de números são rejeitados
                    $faker = 'null';
                    if (!Str::contains($column->getName(), '_type')) {
                        $faker = '$faker->words(3,true)';
                    }
                    $this->request_index_page_table_column[$column->getName(
                    )] = "->addColumnString('{$column->getName()}', '{$column->getName()}')";
                    $this->request_save_page_component[$column->getName(
                    )] = "Input::createString('{$column->getName()}','{$column->getName()}'),";
                    break;
            }

            $cast ? ($this->model_cast[$column->getName()] = $cast) : null;
            $this->model_fillable[] = $column->getName();
            $this->model_rules[$column->getName()] = ($column->getNotnull(
                ) ? 'required' : 'nullable') . ($rule ? "|$rule" : null);
            $this->request_save_rules[$column->getName()] = "nullable" . ($rule ? "|$rule" : null);
            $this->request_save_docs[$column->getName()] = " * @bodyParam {$column->getName()} $type";
            $this->request_index_docs[$column->getName()] = " * @queryParam {$column->getName()} $type";
            $this->model_transfomer[$column->getName()] = $type;
            $this->model_filter[$column->getName()] = $type;
            $this->factory[$column->getName()] = $faker;
        }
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

        $this->updateFile(
            $data,
            "Models/$this->model_name_case.php",
            '###### REPLACE-CASTS-START ######',
            '###### REPLACE-CASTS-END ######'
        );
    }

    private function updateFile($data, $path, $needle_start, $needle_end): void
    {
        $file = $this->getFilePath($path);
        if (!$file) {
            return;
        }
        $file_data = file_get_contents($file);
        $file_data = Convertions::replaceBetween($file_data, $needle_start, $needle_end, $data);
        file_put_contents($file, $file_data);
    }

    private function getFilePath($path): string
    {
        $p = app_path($path);
        if ($this->is_package) {
            $p = base_path(str_replace('//', '/', '/src/' . $path));
        }
        if (!file_exists($p)) {
            $this->log->error("O arquivo $p não existe");
            return '';
        }
        return $p;
    }

    private function buildModelFillable(): void
    {
        $this->log->info('Model Fillable');
        $data = PHP_EOL;
        foreach ($this->model_fillable as $column) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $line = "\t\t'$column'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Models/$this->model_name_case.php",
            '###### REPLACE-FILLABLE-START ######',
            '###### REPLACE-FILLABLE-END ######'
        );
    }

    private function buildModelRules(): void
    {
        $this->log->info('Model Rules');
        $data = PHP_EOL;
        foreach ($this->model_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Models/$this->model_name_case.php",
            '###### REPLACE-RULES-START ######',
            '###### REPLACE-RULES-END ######'
        );
    }

    private function buildModelDates(): void
    {
        $this->log->info('Model Dates');
        $data = PHP_EOL;
        foreach ($this->model_dates as $column) {
            $line = "\t\t'$column'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Models/$this->model_name_case.php",
            '###### REPLACE-DATES-START ######',
            '###### REPLACE-DATES-END ######'
        );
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
            } else {
                if ($column === 'medias') {
                    $line .= "'$column' => $type" . PHP_EOL;
                } else {
                    $line .= "'$column' => " . '$' . $this->model_name_low_case . "->$column," . PHP_EOL;
                }
            }
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Transformers/{$this->model_name_case}Transformer.php",
            '###### REPLACE-TRANSFORMER-START ######',
            '###### REPLACE-TRANSFORMER-END ######'
        );
    }

    private function buildModelFilter(): void
    {
        $this->log->info('Model Filter');
        $data = PHP_EOL;

        foreach ($this->model_transfomer as $column => $type) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }

            /**
             * Se a coluna tiver _id e houver um campo com o mesmo nome sem id
             *
             * Ex1: risk => risk
             * e risk_id => riskId
             *
             * Ex2: responsible_id => responsible
             */
            if (Str::contains($column, '_id') && $this->model_transfomer->get(str_replace('_id', '', $column))) {
                $function_name = Str::camel(str_replace('_id', 'Id', $column));
            } else {
                $function_name = Str::camel(str_replace('_id', '', $column));
            }

            if ($column === 'related_id') {
                $function_name = 'relate';
            }
            if ($column === 'related_type') {
                $function_name = 'relateType';
            }


            switch ($type) {
                case 'date':
                    $functions = "\tpublic function $function_name(\$value){return \$this->whereDate('$column', \$value); }" . PHP_EOL;
                    $functions .= "\tpublic function {$function_name}StartAt(\$value){return \$this->whereDate('$column', '>=', \$value); }" . PHP_EOL;
                    $functions .= "\tpublic function {$function_name}EndAt(\$value){return \$this->whereDate('$column', '<=', \$value); }" . PHP_EOL;
                    break;
                case 'string':
                    if (Str::contains($column, '_type')) {
                        // Quando a função for um morph, não pode haver like
                        $functions = "\tpublic function $function_name(\$value){return \$this->where('$column', \$value); }" . PHP_EOL;
                    } else {
                        $functions = "\tpublic function $function_name(\$value){return \$this->whereLike('$column', \$value); }" . PHP_EOL;
                    }
                    break;
                case 'numeric':
                    $functions = "\tpublic function $function_name(\$value){ if(is_array(\$value)) { return \$this->whereIn('$column', \$value); } return \$this->where('$column', \$value); }" . PHP_EOL;
                    $functions .= "\tpublic function {$function_name}Min(\$value){return \$this->where('$column', '>=', \$value); }" . PHP_EOL;
                    $functions .= "\tpublic function {$function_name}Max(\$value){return \$this->where('$column', '<=', \$value); }" . PHP_EOL;
                    break;
                case 'bool':
                    $functions = "\tpublic function $function_name(\$value){return \$this->whereBool('$column', \$value); }" . PHP_EOL;
                    break;
                default :
                    $functions = null;
            }

            if ($functions) {
                $data .= $functions . PHP_EOL;

                file_put_contents($this->log_file, $functions . PHP_EOL, FILE_APPEND | LOCK_EX);
            }
        }
        $data .= "\t";

        $this->updateFile(
            $data,
            "ModelFilters/{$this->model_name_case}Filter.php",
            '###### REPLACE-FILTERS-START ######',
            '###### REPLACE-FILTERS-END ######'
        );
    }

    private function buildModelFactory(): void
    {
        $this->log->info('Factory');
        $data = PHP_EOL;
        foreach ($this->factory as $column => $faker) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $line = "\t\t'$column' => $faker," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $file = database_path("factories/{$this->model_name_case}Factory.php");

        if (!file_exists($file)) {
            $this->log->error("O arquivo $file não existe");
        } else {
            $file_data = file_get_contents($file);
            $file_data = Convertions::replaceBetween(
                $file_data,
                '###### REPLACE-FACTORY-START ######',
                '###### REPLACE-FACTORY-END ######',
                $data
            );
            file_put_contents($file, $file_data);
        }
    }

    private function buildRequestSaveBlock(): void
    {
        $this->log->info('Request Save Doc Block');
        $data = PHP_EOL;
        $this->request_save_docs['medias_upload'] = ' * @bodyParam medias_upload nullable';
        foreach ($this->request_save_docs as $column => $line) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $data .= $line . PHP_EOL;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
        $data .= " * ";

        $this->updateFile(
            $data,
            "Api/{$this->model_name_case}/{$this->model_name_case}SaveRequest.php",
            '###### REPLACE-SAVE-REQUEST-ANOTATION-START ######',
            '###### REPLACE-SAVE-REQUEST-ANOTATION-END ######'
        );
    }

    private function buildRequestSaveRules(): void
    {
        $this->log->info('Request Save Rules');
        $data = PHP_EOL;
        $this->request_save_rules['medias_upload'] = "nullable|array";
        foreach ($this->request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Api/{$this->model_name_case}/{$this->model_name_case}SaveRequest.php",
            '###### REPLACE-SAVE-REQUEST-RULES-START ######',
            '###### REPLACE-SAVE-REQUEST-RULES-END ######'
        );
    }

    private function buildRequestSavePageComponents(): void
    {
        $this->log->info('Request Save Page Components');
        foreach ($this->request_save_page_component as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            file_put_contents($this->log_file, "\t\t$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }

    private function buildRequestIndexBlock(): void
    {
        $this->log->info('Request Index Doc Block');
        $data = PHP_EOL;
        foreach ($this->request_index_docs as $column => $line) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $data .= $line . PHP_EOL;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
        $data .= " * ";


        $this->updateFile(
            $data,
            "Api/{$this->model_name_case}/{$this->model_name_case}IndexRequest.php",
            '###### REPLACE-INDEX-REQUEST-ANOTATION-START ######',
            '###### REPLACE-INDEX-REQUEST-ANOTATION-END ######'
        );
    }

    private function buildRequestIndexRules(): void
    {
        $this->log->info('Request Index Rules');
        $data = PHP_EOL;
        $this->request_save_rules['medias_upload'] = "nullable|array";
        foreach ($this->request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            $line = "\t\t'$column' => '$rules'," . PHP_EOL;
            $data .= $line;
            file_put_contents($this->log_file, $line, FILE_APPEND | LOCK_EX);
        }
        $data .= "\t\t";

        $this->updateFile(
            $data,
            "Api/{$this->model_name_case}/{$this->model_name_case}IndexRequest.php",
            '###### REPLACE-INDEX-REQUEST-RULES-START ######',
            '###### REPLACE-INDEX-REQUEST-RULES-END ######'
        );
    }

    private function buildRequestIndexPageComponents(): void
    {
        $this->log->info('Request Index Page Table Columns');
        foreach ($this->request_index_page_table_column as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) {
                continue;
            }
            file_put_contents($this->log_file, "\t\t$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }
}
