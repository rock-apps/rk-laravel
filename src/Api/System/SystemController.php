<?php

namespace Rockapps\RkLaravel\Api\System;

use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Models\Role;

/**
 * @resource System
 * @group System
 *
 * System API Requests
 */
class SystemController extends ControllerBase
{
    /**
     * Get All Roles
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\RoleTransformer
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function roleGetAll()
    {
        $roles = Role::all();

        return $this->showAll($roles, 200);
    }

    /**
     * Get All Permissions
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\PermissionTransformer
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function permissionGetAll()
    {
        $permissions = Permission::all();

        return $this->showAll($permissions, 200);
    }

}
