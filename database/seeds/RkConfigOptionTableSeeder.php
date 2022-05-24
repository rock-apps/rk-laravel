<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\ConfigOption;

class RkConfigOptionTableSeeder extends Seeder
{
    public function run(): void
    {
        if (env('DB_CONNECTION') !== 'sqlite') \DB::statement('SET FOREIGN_KEY_CHECKS = 0');


        foreach ([
                     Str::title(str_replace('-', ' ', Constants::CO_CAT_POSTS)),
                     Str::title(str_replace('-', ' ', Constants::CO_PRIORIDADES)),
                 ] as $datum) ConfigOption::create([
            'name' => $datum,
            'type' => Constants::CO_CONFIGURATIONS,
            'icon_family' => 'FontAwesome',
            'icon' => 'caret-right'
        ]);

        $data = ['Comunicado', 'Informe'];
        foreach ($data as $datum) ConfigOption::create(['name' => $datum, 'type' => Constants::CO_CAT_POSTS]);

        ConfigOption::create(['name' => 'Baixa', 'type' => Constants::CO_PRIORIDADES, 'color' => '#d4d4d4', 'back_color' => '#7d7d7d']);
        ConfigOption::create(['name' => 'Normal', 'type' => Constants::CO_PRIORIDADES, 'color' => '#7d93ba', 'back_color' => '#0249c4']);
        ConfigOption::create(['name' => 'Alta', 'type' => Constants::CO_PRIORIDADES, 'color' => '#c29180', 'back_color' => '#c93600']);
        ConfigOption::create(['name' => 'Urgente', 'type' => Constants::CO_PRIORIDADES, 'color' => '#c7919f', 'back_color' => '#bd0032']);

    }
}
