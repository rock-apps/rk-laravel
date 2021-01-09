<?php

use \Rockapps\RkLaravel\Models\Parameter;
use Illuminate\Database\Seeder;

class RkParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if(env('DB_CONNECTION') !== 'sqlite') {
            \DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        }
        Eloquent::unguard();
        Parameter::truncate();

//        Parameter::firstOrCreate([
//            'key' => \App\Constants\Constant::TENANT_LAT_LONG_CENTER,
//            'value' => '-22.475737, -44.050154',
//            'type' => Parameter::TYPE_STRING,
//            'name' => "Latitude e Longitude central de atuação",
//            'description' => "Exemplo: -22.475737, -44.050154",
//            'readonly' => true,
//        ]);

    }
}
