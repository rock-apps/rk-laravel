<?php

namespace Rockapps\RkLaravel\Api\System;

use Exception;
use Illuminate\Http\JsonResponse;
use PragmaRX\Health\Service;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Permission;
use Rockapps\RkLaravel\Services\MenuService;
use Rockapps\RkLaravel\Transformers\PermissionTransformer;

class SystemController extends ControllerBase
{
    public function getObjectStateMachine(): JsonResponse
    {
        return $this->showData(collect(config('state-machine')));
    }

    public function getHealth(Service $health): JsonResponse
    {
        $health->setAction('check');

        $data = collect([]);
        foreach ($health->health() as $health_item) {
            $data[] = $health_item;
        }
        return $this->showData($data);
    }
    public function getHealthDashboard(Service $health): JsonResponse
    {
        $health->setAction('check');

        $data = [];
        foreach ($health->health() as $health_item) {
            $data[] = $health_item;
        }
        return $this->showData(collect([
            'items'=>$data
        ]));
    }
}
