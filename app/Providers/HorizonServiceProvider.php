<?php

namespace App\Providers;

use App\Constants\ParameterKeys;
use App\Models\User;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        // Horizon::routeSmsNotificationsTo('15556667777');
        // Horizon::routeMailNotificationsTo('example@example.com');
         Horizon::routeSlackNotificationsTo(env('BACKUP_SLACK_WEBHOOK'), env('BACKUP_SLACK_CHANNEL'));

        Horizon::night();
    }

    /**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        \Gate::define('viewHorizon', function ($user) {
            /** @var User $user */
            return $user->hasRole(ParameterKeys::ROLE_ADMIN);
//            return in_array($user->email, explode(',', env('MASTER_ADMIN_EMAIL')));
        });
    }
}
