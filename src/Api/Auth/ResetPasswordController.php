<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Config;
use Illuminate\Support\Facades\Password;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\UserTransformer;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tymon\JWTAuth\JWTAuth;

/**
 * @group Auth
 *
 */
class ResetPasswordController extends ControllerBase
{
    /**
     * Reset user's password
     *
     * After receiving the token by email link, user must create a new password.
     *
     * @param ResetPasswordRequest $request
     * @param JWTAuth $JWTAuth
     * @return \Illuminate\Http\JsonResponse
     * @response { "status" : "ok", "token" : "TOKEN" }
     */
    public function resetPassword(ResetPasswordRequest $request, JWTAuth $JWTAuth)
    {
        $response = $this->broker()->reset(
            $this->credentials($request), function ($user, $password) {
            $this->reset($user, $password);
        }
        );

        if ($response !== \Password::PASSWORD_RESET) {
            throw new HttpException(500);
        }

        $user = User::whereEmail($request->get('email'))->firstOrFail();

        $transformer = config('rk-laravel.user.transformer', UserTransformer::class);

        $token = $JWTAuth->fromUser($user);
        return $this->successResponse([
            'status' => 'ok',
            'token' => $token,
            'user' => $user->transform($transformer)
        ], 200);
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return Password::broker();
    }

    /**
     * Get the password reset credentials from the request.
     *
     * @param ResetPasswordRequest $request
     * @return array
     */
    protected function credentials(ResetPasswordRequest $request)
    {
        return $request->only(
            'email', 'password', 'password_confirmation', 'token'
        );
    }

    /**
     * Reset the given user's password.
     *
     * @param \Illuminate\Contracts\Auth\CanResetPassword $user
     * @param string $password
     * @return void
     */
    protected function reset($user, $password)
    {
        $user->password = $password;
        $user->save();
    }
}
