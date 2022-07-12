<?php

namespace Rockapps\RkLaravel\Api\System;

use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Services\MenuService;
use Rockapps\RkLaravel\Transformers\PermissionTransformer;

class SystemController extends ControllerBase
{
    public function getObjectStateMachine()
    {
        return $this->showData(collect(config('state-machine')));
    }

}
