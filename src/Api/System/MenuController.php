<?php

namespace Rockapps\RkLaravel\Api\System;

use Exception;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Services\MenuService;
use Rockapps\RkLaravel\Transformers\PermissionTransformer;

/**
 * @resource Menu
 * @group Menu
 *
 * Menu API Requests
 */
class MenuController extends ControllerBase
{
    /**
     * Get Menu
     *
     * @return JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function getMenu()
    {
        $class = config('rk-laravel.menu.service', MenuService::class);

        return $this->showData($class::run(\Auth::getUser()));
    }

}
