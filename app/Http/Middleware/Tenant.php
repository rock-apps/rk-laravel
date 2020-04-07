<?php

namespace App\Http\Middleware;

use Closure;

class Tenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (app()->bound('sentry')) {
            /** @var \Raven_Client $sentry */
            $sentry = app('sentry');

            // Add user context
            if (\Auth::getUser()) {
                $user = \Auth::getUser();
                \Landlord::addTenant('tenant_id', $user->tenant_id);
                $sentry->user_context([
                    'id' => $user->id,
                    'email' => $user->email,
                    'name' => $user->name,
                    'tenant_id' => $user->tenant_id,
                ]);
            } else {
                $sentry->user_context([]);
            }

            // Add tags context
//            $sentry->tags_context([...]);

            $sentry->setEnvironment(env('APP_ENV'));
        }

        return $next($request);
    }
}
