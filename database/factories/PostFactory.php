<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Models\ConfigOption;
use Rockapps\RkLaravel\Models\Post;
use Rockapps\RkLaravel\Models\PostBlock;
use Rockapps\RkLaravel\Models\User;

$factory->define(Post::class, function (Faker $faker) {

    $priority = ConfigOption::whereType(Constants::CO_PRIORIDADES)->inRandomOrder()->first();
    $category = ConfigOption::whereType(Constants::CO_CAT_POSTS)->inRandomOrder()->first();

    if(!$priority) $priority = ConfigOption::factory(['type'=>Constants::CO_PRIORIDADES]);
    if(!$category) $category = ConfigOption::factory(['type'=>Constants::CO_CAT_POSTS]);

    $user = User::query()->inRandomOrder()->first();
    if(!$user) $user = \factory(User::class)->create();

    return [
        'title' => $faker->sentence,
        'heading' => $faker->sentence,
//        'slug' => 'required|string',
        'content' => $faker->paragraph(4),
//        'type' => Post::TYPE_POST,
        'status' => $faker->randomElement(Post::STATUSES),
        'approved_at' => $faker->dateTimeBetween('-15 days', '+3 days'),
        'posted_at' => $faker->dateTimeBetween('-15 days', '+3 days'),
        'start_at' => $faker->dateTimeBetween('-20 days', '-10 days'),
        'end_at' => $faker->dateTimeBetween('-9 days', '+10 days'),
        'category_id' => $category->id ?? null,
        'priority_id' => $priority->id ?? null,
        'owner_id' => $user->id,
        'owner_type'=> User::class,
        'visibility' => 'PUBLIC',
    ];
});

$factory->define(PostBlock::class, function (Faker $faker) {
    return [
        'content' => $faker->paragraphs(4, true),
        'type' => PostBlock::TYPE_TEXT,
        'sequence' => 1,
//        'post_id',
//        'text_size',
//        'bold',
//        'italic',
//        'color',
//        'style',
    ];
});

$factory->afterCreating(Post::class, function (Post $post) {
    \factory(PostBlock::class, 3)->create([
        'post_id' => $post->id
    ]);
});
