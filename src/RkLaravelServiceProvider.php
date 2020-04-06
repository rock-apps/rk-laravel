<?php

namespace Rockapps\RkLaravel;

use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\ServiceProvider;

class RkLaravelServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function boot()
    {
        /*
         * Optional methods to load your package assets
         */
        // $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'rk-laravel');
        // $this->loadViewsFrom(__DIR__.'/../resources/views', 'rk-laravel');
         $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        // $this->loadRoutesFrom(__DIR__.'/routes.php');
//         $this->loadFaRoutesFrom(__DIR__.'/routes.php');
        $this->registerEloquentFactoriesFrom(__DIR__.'/../database/factories');
        $this->registerEloquentFactoriesFrom(__DIR__.'/../tests/factories');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/config.php' => config_path('rk-laravel.php'),
            ], 'config');

            if (! class_exists('CreatePostsTable')) {
                $this->publishes([
                    __DIR__ . '/../database/migrations/create_parameters_table.php.stub' => database_path('migrations/' . date('Y_m_d_His', time()) . '_create_parameters_table.php'),
                    __DIR__ . '/../database/migrations/create_users_table.php.stub' => database_path('migrations/' . date('Y_m_d_His', time()) . '_create_users_table.php'),
                    __DIR__ . '/../database/migrations/create_user_devices_table.php.stub' => database_path('migrations/' . date('Y_m_d_His', time()) . 'create_user_devices_table.php'),
                    __DIR__ . '/../database/migrations/create_addresses_table.php.stub' => database_path('migrations/' . date('Y_m_d_His', time()) . '_create_addresses_table.php'),
                    // you can add any number of migrations here
                ], 'migrations');
            }

            // Publishing the views.
            /*$this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/rk-laravel'),
            ], 'views');*/

            // Publishing assets.
            /*$this->publishes([
                __DIR__.'/../resources/assets' => public_path('vendor/rk-laravel'),
            ], 'assets');*/

            // Publishing the translation files.
            /*$this->publishes([
                __DIR__.'/../resources/lang' => resource_path('lang/vendor/rk-laravel'),
            ], 'lang');*/

            // Registering package commands.
            // $this->commands([]);
        }
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        // Automatically apply the package configuration
        $this->mergeConfigFrom(__DIR__.'/../config/config.php', 'rk-laravel');

        // Register the main class to use with the facade
        $this->app->singleton('rk-laravel', function () {
            return new RkLaravel;
        });
    }

    /**
     * Register factories.
     *
     * @param string $path
     * @return void
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    protected function registerEloquentFactoriesFrom($path)
    {
        $this->app->make(Factory::class)->load($path);
    }
}
