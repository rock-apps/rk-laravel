<?php

namespace Rockapps\RkLaravel\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Jobs\UserLastAccessUpdateJob;

class UserLastAccessUpdate
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = \Auth::getUser();

        /**
         * Este middleware precisa ser executado após o rk.auth
         * para garantir que o usuário foi autenticado
         */
        if ($user) {
            $diff = config('rk-laravel.user.last_access_middleware_diff_seconds', 60 * 60 * 24);
            if (!$user->last_access_at || $user->last_access_at->diffInSeconds(now()) >= $diff) {
                UserLastAccessUpdateJob::dispatch([
                    'user' => $user,
                ]);
            }
        }

        return $next($request);
    }
}
