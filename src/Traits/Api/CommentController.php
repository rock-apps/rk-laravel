<?php

namespace Rockapps\RkLaravel\Traits\Api;

use Illuminate\Http\JsonResponse;
use Rockapps\RkLaravel\Api\Comment\CommentModelSaveRequest;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Interfaces\CommentableInterface;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\Commentable;

trait CommentController
{

    /**
     * Set Comment
     *
     * @param int $id
     * @param CommentModelSaveRequest $request
     * @return JsonResponse
     * @queryParam id required
     * @bodyParam description
     */
    public function comment($id, CommentModelSaveRequest $request): JsonResponse
    {
        $model = $this->model;
        if (!$model) {
            throw new ResourceException('É necessário definir o $model no controller');
        }

        /** @var ModelBase|Commentable|CommentableInterface $object */
        $object = $model::filter()->findOrFail($id);
        if (!($object instanceof CommentableInterface)) {
            throw new ResourceException("O objeto não pode ser comentado");
        }
        \Auth::getUser()->comment($object, $request->get('comment'));

        return $this->showOne($object, 200);
    }

}
