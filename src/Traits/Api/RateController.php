<?php

namespace Rockapps\RkLaravel\Traits\Api;

use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\Rate\RateModelSaveRequest;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\Rate\Rateable;

trait RateController
{
    /**
     * Set Rate
     *
     * @param int $id
     * @param RateModelSaveRequest $request
     * @return JsonResponse
     * @queryParam id required
     * @bodyParam value required 1 to 5.
     * @bodyParam description
     */
    public function rate($id, RateModelSaveRequest $request): JsonResponse
    {
        $model = $this->model;
        if (!$model) {
            throw new ResourceException('É necessário definir o $model no controller');
        }

        /** @var ModelBase|Rateable $object */
        $object = $model::filter()->findOrFail($id);
        if (!\method_exists($object, 'ratings')) {
            throw new ResourceException("O objeto não pode ser avaliado");
        }
        \Auth::getUser()->rate($object, $request->get('value'), $request->get('description'));

        return $this->showOne($object, 200);
    }

}
