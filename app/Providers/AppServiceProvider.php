<?php

namespace App\Providers;

use App\Models\Combat;
use App\Models\Tournament;
use App\Models\TournamentRegistration;
use App\Observers\CombatObserver;
use App\Observers\TournamentObserver;
use App\Observers\TournamentRegistrationObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
//        \DB::listen(function ($event) {
//            dump($event->sql);
//            dump($event->bindings);
//        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {

    }
}
