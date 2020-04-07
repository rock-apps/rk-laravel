<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Auth;
use Rockapps\RkLaravel\Api\ControllerBase;

/**
 * @group Auth
 *
 */
class UserController extends ControllerBase
{
    /**
     * Create a new AuthController instance.
     *
     */
    public function __construct()
    {
        parent::__construct();
        $this->middleware('auth:api', []);
    }

    /**
     * Get the authenticated User
     *
     * @transformer \App\Transformers\UserTransformer
     * @authenticated
     */
    public function me()
    {
        return response()->json(Auth::guard()->user());
    }

}
