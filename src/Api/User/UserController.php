<?php

namespace Rockapps\RkLaravel\Api\User;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\Image;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;

/**
 * @resource User
 * @group Users
 *
 * User API Requests
 */
class UserController extends ControllerBase
{
    /**
     * Get All Users
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\UserTransformer
     * @param UserIndexRequest $request
     * @return JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index(UserIndexRequest $request)
    {
        $users = User::filter($request->all())->get();

        return $this->showAll($users);
    }

    /**
     * Create new User
     *
     * Create a new User description
     *
     * @transformer \Rockapps\RkLaravel\Transformers\UserTransformer
     * @authenticated
     * @param UserSaveRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function store(UserSaveRequest $request)
    {
        $user = new User($request->all());
        $user->save();

        return $this->showOne($user, 201);
    }

    /**
     * Get specific User
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\UserTransformer
     * @queryParam id required The id of the user.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);

        return $this->showOne($user, 200);
    }

    /**
     * Update User
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\UserTransformer
     * @param UserSaveRequest $request
     * @queryParam id required The id of the user.
     * @param int $id
     * @return JsonResponse
     */
    public function update(UserSaveRequest $request, $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
        $user->fill($request->except(['photo_upload']));
        $path = Image::storeMediable($request->get('photo_upload'), 'user', $user->id);
        if ($path) $user->photo = env('APP_URL') . '/v1/files/view/' . $path;

        $user->save();

        return $this->showOne($user, 200);
    }

    /**
     * Add Role to User
     *
     * @authenticated
     * @queryParam user_id required The id of the user.
     * @queryParam role_id required The id of the role.
     * @transformer \Rockapps\RkLaravel\Transformers\UserTransformer
     * @param $user_id
     * @param $role_id
     * @return JsonResponse
     * @return Response
     * @throws Exception
     */
    public function roleAdd($user_id, $role_id)
    {
        /** @var User $user */
        $user = User::findOrFail($user_id);
        /** @var Role $role */
        $role = Role::find($role_id);
        if (!$role) {
            $role = Role::findOrFailByName($role_id);
        }

        if (!$user->hasRole($role->name)) {
            $user->attachRole($role);
        }

        return $this->showOne($user, 201);
    }

    /**
     * Remove Role from User
     *
     * @authenticated
     * @queryParam user_id required The id of the user.
     * @queryParam role_id required The id of the role.
     * @transformer \Rockapps\RkLaravel\Transformers\UserTransformer
     * @param $user_id
     * @param $role_id
     * @return JsonResponse
     * @return Response
     * @throws Exception
     */
    public function roleDestroy($user_id, $role_id)
    {
        /** @var User $user */
        $user = User::findOrFail($user_id);
        /** @var Role $role */
        $role = Role::find($role_id);
        if (!$role) {
            $role = Role::findOrFailByName($role_id);
        }

        $user->detachRole($role);

        $user->save();
        return $this->showOne($user, 200);
    }

}
