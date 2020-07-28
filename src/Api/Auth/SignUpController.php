<?php

namespace Rockapps\RkLaravel\Api\Auth;

use Config;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\UserTransformer;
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
        $user->fill($request->except($user->fillable_admin));
        $user->save();

        $allowed_roles = config('rk-laravel.sign_up.allowed_roles');
        if (in_array($role, $allowed_roles)) {
            $role = Role::findOrFailByName($role);
            $user->attachRole($role);
        } else {
            throw new ResourceException("Não é permitido se cadastrar com esse perfil ($role)");
        }

//        /** @var User $refereer */
//        $refereer = User::where('invitation_code', Str::upper($request->get('refereer_code')))->first();
//        if ($refereer) {
//            $user->refereer_id = $refereer->id;
//            $user->save();
//        }
        $transformer = config('rk-laravel.user.transformer', UserTransformer::class);

        $notification = config('rk-laravel.sign_up.user_activation_notification');
        if ($notification) {
            \Notification::send([$user], new $notification($user));
        }

        DB::commit();

        if (!Config::get('boilerplate.sign_up.release_token')) {
            return $this->successResponse([
                'status' => 'ok'
            ], 201);
        }

        $token = $JWTAuth->fromUser($user);
        return $this->successResponse([
            'status' => 'ok',
            'token' => $token,
            'user' => $user->transform($transformer)
        ], 201);
    }
}
