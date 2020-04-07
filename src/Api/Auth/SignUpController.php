<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use App\Notifications\UserEmailActivation;
use Config;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Tymon\JWTAuth\JWTAuth;

/**
 * @group Auth
 *
 */
class SignUpController extends ControllerBase
{
    /**
     * Customer Sign Up
     *
     * Ao criar como prestador, uma company será criada automaticamente e vinculado ao usuário
     *
     * @param SignUpRequest $request
     * @param JWTAuth $JWTAuth
     * @param $role
     * @return JsonResponse
     * @throws Exception
     * @response { "status" : "ok", "token" : "TOKEN", "user" : ["USER DATA"] }
     * @queryParam role required User Role. Can be CLIENTE or PRESTADOR Example: CLIENTE
     */
    public function signUp(SignUpRequest $request, JWTAuth $JWTAuth, $role)
    {
        \DB::beginTransaction();
        $user = new User($request->all());
        $user->save();

        $role = Role::findOrFailByName($role);
        $user->attachRole($role);

        /** @var User $refereer */
        $refereer = User::where('invitation_code', Str::upper($request->get('refereer_code')))->first();
        if ($refereer) {
            $user->refereer_id = $refereer->id;
            $user->save();
        }

        \Notification::send([$user], new UserEmailActivation($user));

        DB::commit();

        if (!Config::get('boilerplate.sign_up.release_token')) {
            return response()->json([
                'status' => 'ok'
            ], 201);
        }

        $token = $JWTAuth->fromUser($user);
        return response()->json([
            'status' => 'ok',
            'token' => $token,
            'user' => $user->transform()
        ], 201);
    }
}
