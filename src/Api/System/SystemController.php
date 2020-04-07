<?php

namespace App\Api\V1\Controllers\System;

use App\Api\V1\Controllers\ApiController;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Response;

/**
 * @resource System
 * @group System
 *
 * System API Requests
 */
class SystemController extends ApiController
{
    /**
     * Get All Roles
     *
     * [ADMIN]
     *
     * @transformerCollection \App\Transformers\RoleTransformer
     * @return Response
     * @authenticated
     */
    public function roleGetAll()
    {
        $roles = Role::all();

        return $this->showAll($roles, 200);
    }

    /**
     * Get All Permissions
     *
     * [ADMIN]
     *
     * @transformerCollection \App\Transformers\PermissionTransformer
     * @return Response
     * @authenticated
     */
    public function permissionGetAll()
    {
        $permissions = Permission::all();

        return $this->showAll($permissions, 200);
    }

    /**
     * View File
     * @param $name
     * @return Response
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

        $response = \Response::make($file, 200)
//            ->header('Cache-Control','max-age=2592000')
            ->header("Content-Type", $type)
            ->setMaxAge(6048000) //seconds
            ->setPublic();

        return $response;

    }

    public function command($command)
    {
        if ($command !== 'migrate:fresh --seed') {
            $command .= ' -F';
        }
        \Artisan::call($command);
    }
}
