<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Traits\CustomLogTrait;

class ExportModelColumns extends Command
{
    use CustomLogTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'dev:export-model-columns {table?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export Model Columns';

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
        \Artisan::call('migrate:fresh');

        $table = $this->argument('table');

        $tables = [];
        foreach (\Schema::getConnection()->getDoctrineSchemaManager()->listTables() as $table_item)
            $tables[] = $table_item->getName();
        if ($table) {
            if (!in_array($table, $tables)) {
                throw new \Exception("A table $table não está disponível!");
            }
        } else {
            $table = $this->choice('Escolha uma tabela', $tables);
        }

        // Inicia o logger
        $this->log_echo = true;
        $this->log_file = storage_path('/logs/model_columns/' . "$table.log");
        file_put_contents($this->log_file, 'Início'); // Limpa o arquivo
        $this->initLog();

        $this->log->info("LOG File: $this->log_file");

        $columns = \Schema::getConnection()->getDoctrineSchemaManager()->listTableColumns($table);

        $request_save_rules = collect([]);
        $request_save_docs = collect([]);
        $request_save_page_component = collect([]);
        $request_index_docs = collect([]);
        $request_index_page_table_column = collect([]);
        $model_fillable = collect([]);
        $model_filter = collect([]);
        $model_rules = collect([]);
        $model_cast = collect([]);
        $model_transfomer = collect([]);
        $factory = collect([]);
        foreach ($columns as $column) {
            $cast = null;
            $faker = null;
            switch (get_class($column->getType())) {
                case \Doctrine\DBAL\Types\DateTimeType::class:
                case \Doctrine\DBAL\Types\DateType::class:
                    $type = 'date';
                    $faker = '$faker->dateTimeBetween(\'2000-01-01\',\'2022-01-01\')->format(\'Y-m-d\')';
                    $request_index_page_table_column[$column->getName()] = "->addColumnDate('{$column->getName()}', '{$column->getName()}', 'DD/MM/ YY HH:mm')";
                    $request_save_page_component[$column->getName()] = "Date::createDate('{$column->getName()}','{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\FloatType::class:
                    $cast = 'float';
                    $type = 'numeric';
                    $faker = '$faker->randomFloat(null,0,10000)';
                    $request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\IntegerType::class:
                case \Doctrine\DBAL\Types\SmallIntType::class:
                case \Doctrine\DBAL\Types\BigIntType::class:
                    $type = 'numeric';
                    $cast = 'int';
                    $faker = '$faker->numberBetween(0,10000)';
                    $request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 0)";
                    $request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',0,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\DecimalType::class:
                    $type = 'numeric';
                    $cast = 'float';
                    $faker = '$faker->randomFloat(2,0,10000)';
                    $request_index_page_table_column[$column->getName()] = "->addColumnNumber('{$column->getName()}', '{$column->getName()}', 2)";
                    $request_save_page_component[$column->getName()] = "Number::createNumber('{$column->getName()}',2,'{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\ArrayType::class:
                    $type = 'array';
                    $cast = 'array';
                    break;
                case \Doctrine\DBAL\Types\BooleanType::class:
                    $type = 'bool';
                    $cast = 'bool';
                    $faker = '$faker->boolean()';
                    $request_index_page_table_column[$column->getName()] = "->addColumnBool('{$column->getName()}', '{$column->getName()}')";
                    $request_save_page_component[$column->getName()] = "Switche::create('{$column->getName()}','{$column->getName()}'),";
                    break;
                case \Doctrine\DBAL\Types\StringType::class:
                default:
                    $type = 'string';
                    $faker = '$faker->words(3,true)';
                    $request_index_page_table_column[$column->getName()] = "->addColumnString('{$column->getName()}', '{$column->getName()}')";
                    $request_save_page_component[$column->getName()] = "Input::createString('{$column->getName()}','{$column->getName()}'),";
                    break;
            }

            $cast ? ($model_cast[$column->getName()] = $cast) : null;
            $model_fillable[] = $column->getName();
            $model_rules[$column->getName()] = ($column->getNotnull() ? 'required' : 'nullable') . "|$type";
            $request_save_rules[$column->getName()] = "nullable|$type";
            $request_save_docs[$column->getName()] = " * @bodyParam {$column->getName()} $type";
            $request_index_docs[$column->getName()] = " * @queryParam {$column->getName()} $type";
            $model_transfomer[$column->getName()] = $type;
            $model_filter[$column->getName()] = $type;
            $factory[$column->getName()] = $faker;
        }


        $this->log->info('Model Cast');
        foreach ($model_cast as $column => $cast)
            file_put_contents($this->log_file, "'$column' => '$cast'," . PHP_EOL, FILE_APPEND | LOCK_EX);


        $this->log->info('Model Fillable');
        foreach ($model_fillable as $column) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "'$column'," . PHP_EOL, FILE_APPEND | LOCK_EX);
        }


        $this->log->info('Model Rules');
        foreach ($model_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "'$column' => '$rules'," . PHP_EOL, FILE_APPEND | LOCK_EX);
        }


        $this->log->info('Model Transformer');
        $model_transfomer['medias'] = '$this->transformMedias($' . $table . "),";
        foreach ($model_transfomer as $column => $type) {
            if ($type === 'date') {
                file_put_contents($this->log_file, "'$column' => " . '(string) $' . $table . "->$column," . PHP_EOL, FILE_APPEND | LOCK_EX);
            } else if ($column === 'medias') {
                file_put_contents($this->log_file, "'$column' => $type" . PHP_EOL, FILE_APPEND | LOCK_EX);
            } else {
                file_put_contents($this->log_file, "'$column' => " . '$' . $table . "->$column," . PHP_EOL, FILE_APPEND | LOCK_EX);
            }
        }


        $this->log->info('Model Filter');
        foreach ($model_transfomer as $column => $type) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            $function_name = Str::camel(str_replace('_id', '', $column));

            switch ($type) {
                case 'date':
                    $function = "public function $function_name(\$value){ return \$this->whereDate('$column',\$value); }";
                    break;
                case 'string':
                    $function = "public function $function_name(\$value){ return \$this->whereLike('$column',\$value); }";
                    break;
                case 'numeric':
                    $function = "public function $function_name(\$value){ return \$this->where('$column',\$value); }";
                    break;
                case 'bool':
                    $function = "public function $function_name(\$value){ return \$this->whereBool('$column',\$value); }";
                    break;
                default:
                    $function = null;
            }

            if ($function) file_put_contents($this->log_file, $function . PHP_EOL, FILE_APPEND | LOCK_EX);

        }


        $this->log->info('Factory');
        foreach ($factory as $column => $faker) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "'$column' => $faker," . PHP_EOL, FILE_APPEND | LOCK_EX);
        }


        $this->log->info('Request Save Doc Block');
        $request_save_docs['medias_upload'] = ' * @bodyParam medias_upload nullable';
        foreach ($request_save_docs as $column => $line) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        $this->log->info('Request Save Rules');
        $request_save_rules['medias_upload'] = "nullable|array";
        foreach ($request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "'$column' => '$rules'," . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        $this->log->info('Request Save Page Components');
        foreach ($request_save_page_component as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }


        $this->log->info('Request Index Doc Block');
        foreach ($request_index_docs as $column => $line) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        $this->log->info('Request Index Rules');
        $request_save_rules['medias_upload'] = "nullable|array";
        foreach ($request_save_rules as $column => $rules) {
            if (in_array($column, ['id', 'deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "'$column' => '$rules'," . PHP_EOL, FILE_APPEND | LOCK_EX);
        }

        $this->log->info('Request Index Page Table Columns');
        foreach ($request_index_page_table_column as $column => $column_data) {
            if (in_array($column, ['deleted_at', 'created_at', 'updated_at'])) continue;
            file_put_contents($this->log_file, "$column_data" . PHP_EOL, FILE_APPEND | LOCK_EX);
        }


        return 0;
    }
}
