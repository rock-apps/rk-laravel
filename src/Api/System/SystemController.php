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

    /**
     * View File
     * @param $name
     * @return \Illuminate\Http\Response
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     * @queryParam $name required The name of the file to render
     */
    public function fileView($name)
    {
        $path = storage_path('app/upload/images/' . $name);
        if (!file_exists($path)) {
//            throw new NotFoundHttpException('Image Not Found');
            $type = \Storage::mimeType('images/empty-placeholder.png');
            $file = \Storage::get('images/empty-placeholder.png');
        } else {
            $type = \Storage::mimeType('upload/images/' . $name);
            $file = \Storage::get('upload/images/' . $name);
        }

        return \Response::make($file, 200)
//            ->header('Cache-Control','max-age=2592000')
            ->header("Content-Type", $type)
            ->setMaxAge(6048000) //seconds
            ->setPublic();
    }

}
