<?php

namespace Rockapps\RkLaravel\Api\Auth;

use App\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\User;
use Illuminate\Support\Facades\Password;
use Rockapps\RkLaravel\Api\ControllerBase;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * @group Auth
 *
 */
class ForgotPasswordController extends ControllerBase
{
    /**
     * Forgot Password
     *
     * User ask for another password. User will receive a new e-mail with a link for creating a new password.
     *
     * The response is 200 even if the user is not found in database.
     *
     * @param ForgotPasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @response { "status" : "ok" }
     */
    public function sendResetEmail(ForgotPasswordRequest $request)
    {
        $user = User::where('email', '=', $request->get('email'))->first();

        if (!$user) {

//            return response()->json([
//                'status' => 'ok'
//            ], 200);
            throw new ResourceException('E-mail não encontrado');
        }

        $broker = $this->getPasswordBroker();
        $sendingResponse = $broker->sendResetLink($request->only('email'));

        if ($sendingResponse !== Password::RESET_LINK_SENT) {
            throw new HttpException(500);
        }

        return response()->json([
            'status' => 'ok'
        ], 200);
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    private function getPasswordBroker()
    {
        return Password::broker();
    }
}
