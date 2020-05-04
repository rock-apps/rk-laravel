<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Auth;
use Rockapps\RkLaravel\Api\ControllerBase;

/**
 * @group Auth
 *
 */
class RefreshController extends ControllerBase
{
    /**
     * Refresh a token
     *
     * Periodicamente o token é desativado precisando ser refrescado para reutilização.
     * Essa configuração depende do backend.
     *
     * @authenticated
     * @return \Illuminate\Http\JsonResponse
     * @response { "status" : "ok", "token" : "TOKEN", "expires_in" : "12345678" }
     *
     */
    public function refresh()
    {
        $token = Auth::guard()->refresh();

        return $this->successResponse([
            'status' => 'ok',
            'token' => $token,
            'expires_in' => Auth::guard()->factory()->getTTL() * 60
        ], 200);
    }
}
