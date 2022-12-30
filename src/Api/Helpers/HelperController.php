<?php

namespace Rockapps\RkLaravel\Api\Helpers;

use Dingo\Api\Http\Request;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\ModelBase;

class HelperController extends ControllerBase
{

    public function objectChangeSequence(Request $request): JsonResponse
    {
        $class = $request->get('object');
        $field = $request->get('rowKey');

        \DB::beginTransaction();
        $ids = $request->get('id');

        /** @var ModelBase $class */
        foreach ($ids as $k => $id) {
            $object = $class::filter()->findOrFail($id);
            $object->$field = $k + 1;
            $object->save();
        }

        // Atualiza os objetos
        $objects = $class::filter()->whereIn('id', $ids)->get();
        \DB::commit();

        return $this->showAll($objects);
    }

}
