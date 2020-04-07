<?php

namespace App\Api\V1\Controllers\User;

use App\Api\V1\Controllers\ApiController;
use App\Api\V1\Requests\User\UserIndexRequest;
use App\Api\V1\Requests\User\UserSaveRequest;
use App\Api\V1\Requests\UserBankAccountSaveRequest;
use App\Api\V1\Requests\UserInviteRequest;
use App\Helpers\ExpoPushMessage;
use App\Helpers\Image;
use App\Helpers\PagarMe;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDevice;
use App\Notifications\UserInvite;
use Auth;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Throwable;

/**
 * @resource User
 * @group Users
 *
 * User API Requests
 */
class UserController extends ApiController
{
    /**
     * Add user device
     *
     * Add user device to receive notifications
     *
     * @transformer \App\Transformers\UserTransformer
     * @queryParam registration_id required Registration id of the user device.
     * @param $registration_id
     * @return JsonResponse
     * @throws Throwable
     * @authenticated
     */
    public function addDevice($registration_id)
    {
        $user = Auth::getUser();
        /** @var UserDevice $device */
        $device = UserDevice::where('registration_id', $registration_id)->get()->first();

        if ($device) {
            $device->user_id = $user->id;
            $device->save();
        } else {
            $device = new UserDevice([
                'user_id' => $user->id,
                'registration_id' => $registration_id
            ]);
            $device->save();
        }

        ExpoPushMessage::subscribe($user->getExpoChannel(), $registration_id);

        return $this->showOne($user, 200);
    }

    /**
     * Update Me
     *
     * @transformer \App\Transformers\UserTransformer
     * @param UserSaveRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function updateMe(UserSaveRequest $request)
    {
        /** @var User $user */
        $user = $this->currentUser;
        $user->fill($request->except(['photo_upload', 'suspended']));
        $path = Image::storeB64($request->get('photo_upload'), 'user', $user->id);
        if ($path) {
            $user->photo = env('APP_URL') . '/v1/files/view/' . $path;
        }
        $user->save();

        return $this->showOne($user, 200);
    }

    /**
     * Invite
     *
     * @transformer \App\Transformers\UserTransformer
     * @param UserInviteRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function invite(UserInviteRequest $request)
    {
        /** @var User $user */
        $user = Auth::getUser();
        $user->notify(new UserInvite($request->get('email'),$request->get('name')));

        return $this->successResponse(['OK'], 200);
    }

    /**
     * Create new User Bank Account
     *
     * Create a new user bank account
     *
     * @param UserBankAccountSaveRequest $request
     * @param $id
     * @return JsonResponse
     * @transformer \App\Transformers\CompanyTransformer
     * @throws Exception
     */
    public function updateBankAccount(UserBankAccountSaveRequest $request, $id)
    {
        /** @var User $user */
        $user = Auth::getUser();
        DB::beginTransaction();
        if ($user->hasRole('admin')) {
            $user = User::findOrFail($id);
        }

        $data_cc = $request->all();
        $user->bank_code = $data_cc['bank_code'];
        $user->agencia = $data_cc['agencia'];
        $user->agencia_dv = $data_cc['agencia_dv'];
        $user->conta = $data_cc['conta'];
        $user->conta_dv = $data_cc['conta_dv'];
        $user->document_number = $data_cc['document_number'];
        $user->type = $data_cc['type'];
        $user->legal_name = $data_cc['legal_name'];

        $bank_account_id = PagarMe::createBankAccount(
            $user,
            $data_cc['bank_code'],
            $data_cc['agencia'],
            $data_cc['agencia_dv'],
            $data_cc['conta'],
            $data_cc['conta_dv'],
            $data_cc['document_number'],
            $data_cc['legal_name'],
            $data_cc['type']
        );

        PagarMe::createUpdateRecebedor($user, $bank_account_id);
        $user->save();

        DB::commit();
        return $this->showOne($user, 200);
    }

    /**
     * Logged User Info
     *
     * @transformer \App\Transformers\UserTransformer
     * @return JsonResponse
     * @authenticated
     */
    public function me()
    {
        /** @var User $user */
        $user = $this->currentUser;

        return $this->showOne($user, 200);
    }

    /**
     * [ADMIN] Get All Users
     *
     * @transformerCollection \App\Transformers\UserTransformer
     * @param UserIndexRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function index(UserIndexRequest $request)
    {
        $roles = explode(',', $request->get('roles'));

        if ($roles && $roles[0]) {
            $query = User::withRoles($roles);
        } else {
            $query = User::query();
        }

        $users = $query->get();

        return $this->showAll($users);
    }

    /**
     * [ADMIN] Create new User
     *
     * Create a new User description
     *
     * @transformer \App\Transformers\UserTransformer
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
     * [ADMIN] Get specific User
     *
     * @authenticated
     * @transformer \App\Transformers\UserTransformer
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
     * [ADMIN] Update User
     *
     * @authenticated
     * @transformer \App\Transformers\UserTransformer
     * @param UserSaveRequest $request
     * @queryParam id required The id of the user.
     * @param int $id
     * @return JsonResponse
     */
    public function update(UserSaveRequest $request, $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
//var_dump($request->except(['photo_upload']));die();
        $user->fill($request->except(['photo_upload']));
        $path = Image::storeB64($request->get('photo_upload'), 'user', $user->id);
        if ($path) {
            $user->photo = env('APP_URL') . '/v1/files/view/' . $path;
        }
        $user->save();

        return $this->showOne($user, 200);
    }

    /**
     * [ADMIN] Add Role to User
     *
     * @authenticated
     * @queryParam user_id required The id of the user.
     * @queryParam role_id required The id of the role.
     * @transformer \App\Transformers\UserTransformer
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
     * [ADMIN] Remove Role from User
     *
     * @authenticated
     * @queryParam user_id required The id of the user.
     * @queryParam role_id required The id of the role.
     * @transformer \App\Transformers\UserTransformer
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

    /**
     * Delete User
     *
     * @authenticated
     * @queryParam id required The id of the user.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);

        $user->delete();

        return $this->successDelete();
    }
}
