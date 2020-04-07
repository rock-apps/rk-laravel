<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Auth;
use Rockapps\RkLaravel\Api\ControllerBase;

/**
 * @group Auth
 *
 */
class LogoutController extends ControllerBase
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', []);
    }

    /**
     * Log the user out (Invalidate the token)
     *
     * @authenticated
     * @return \Illuminate\Http\JsonResponse
     * @response { "message" : "Successfully logged out" }
     */
    public function logout()
    {
        Auth::guard()->logout();

        return response()
            ->json(['message' => 'Successfully logged out']);
    }
}
