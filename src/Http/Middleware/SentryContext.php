<?php

namespace Rockapps\RkLaravel\Http\Middleware;

use Closure;
use Sentry\Laravel\SentryHandler;
use Sentry\State\Scope;

class SentryContext
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (app()->bound('sentry')) {
            /** @var \Sentry\State\Hub $sentry */
            $hub = app('sentry');
            $handler = new SentryHandler($hub);
            $handler->setRelease(env('APP_VERSION', 'APP_VERSION_UNSET'));
            $handler->setEnvironment(env('APP_ENV') . 'asaa');

            // Add user context
            if (\Auth::getUser()) {
                $hub->configureScope(function (Scope $scope) {
                    $user = \Auth::getUser();
                    $scope->setUser([
                        'id' => $user->id,
                        'email' => $user->email,
                        'name' => $user->name
                    ]);
                    if (config('rk-laravel.sentry.log_user_token')) {
                        $scope->setExtras([
                            'authorization' => request()->header('authorization')
                        ]);
                    }
                });
            }
            if (config('rk-laravel.sentry.log_all_request')) {
                $hub->captureMessage('Captura');
            }
        }

        return $next($request);
    }
}
