<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Auth;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\UserTransformer;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\JWTAuth;

/**
 * @group Auth
 *
 */
class LoginController extends ControllerBase
{
    /**
     * Log the user in
     *
     * @param LoginRequest $request
     * @param JWTAuth $JWTAuth
     * @return \Illuminate\Http\JsonResponse
     * @response { "status" : "ok", "token" : "TOKEN", "expires_in" : "12345678", "user" : ["USER DATA"] }
     */
    public function login(LoginRequest $request, JWTAuth $JWTAuth)
    {
        $credentials = $request->only(['email', 'password']);

        try {
            $token = Auth::guard()->attempt($credentials);

            if (!$token) {
                throw new AccessDeniedHttpException(__('auth.failed'));
            }

        } catch (JWTException $e) {
            throw new HttpException(500, $e->getMessage());
        }
        $user = User::whereEmail($credentials['email'])->firstOrFail();

        if ($user->isSuspended()) {
            throw new AccessDeniedHttpException(__('auth.suspended'));
        }

        $transformer = config('rk-laravel.user.transformer', UserTransformer::class);

        return $this->successResponse([
            'status' => 'ok',
            'token' => $token,
            'expires_in' => Auth::guard()->factory()->getTTL() * 60,
            'user' => $user->transform($transformer)
        ], 200);
    }
}
