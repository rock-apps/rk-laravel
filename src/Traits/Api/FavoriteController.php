<?php

namespace Rockapps\RkLaravel\Traits\Api;

use EloquentFilter\Filterable;
use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Interfaces\FavoritableInterface;
use Rockapps\RkLaravel\Models\ModelBase;

trait FavoriteController
{

    /**
     * Set Favorite
     *
     * @param int $id
     * @param $value
     * @return JsonResponse
     * @queryParam id required
     * @queryParam value required 1 or 0.
     */
    public function favorite($id, $value): JsonResponse
    {
        $model = $this->model;
        if (!$model) {
            throw new ResourceException('É necessário definir o $model no controller');
        }

        /** @var ModelBase|Filterable|FavoritableInterface $object */
        $object = $model::filter()->findOrFail($id);
        if (!($object instanceof FavoritableInterface)) {
            throw new ResourceException("O objeto não pode ser favoritado");
        }
        \Auth::getUser()->favorite($object, $value);

        return $this->showOne($object, 200);
    }

}
