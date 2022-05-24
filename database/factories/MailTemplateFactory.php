<?php

/** @var Factory $factory */

use Rockapps\RkLaravel\Models\MailTemplate;
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\TemplateMailable\CustomerBirthdayMail;

$factory->define(MailTemplate::class, function (Faker $faker) {
    //$status = \Rockapps\RkLaravel\Models\ConfigOption::whereType(\App\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
        'mailable' => $faker->words(3, true),
        'name' => $faker->words(3, true),
        'type' => $faker->words(3, true),
        'substitutions' => $faker->words(3, true),
        'subject' => $faker->words(3, true),
        'html_template' => $faker->words(3, true),
        'text_template' => $faker->words(3, true),
        ###### REPLACE-FACTORY-END ######

//        'name' => 'Email de aniversário para clientes',
        'type' => 'Relacionamento com Cliente',
        'substitutions' => '{{name}} - Nome do Cliente <br/>{{teste}} - Outro conteúdo',
        'mailable' => CustomerBirthdayMail::class,
        'subject' => 'Feliz Aniversário!',
        'html_template' => '<p>Olá, {{ name }}.</p><p>Desejamos um feliz aniversário.</p>',
        'text_template' => "Olá, {{ name }}.\nDesejamos um feliz aniversário."
    ];
});

