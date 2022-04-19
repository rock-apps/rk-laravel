<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentHasRequestTrait
{
    public function setRequest(string $request): self
    {
        if (!class_exists($request)) throw new ResourceException("A request $request não existe");

        return $this->setKeyValue(self::rkReactJsRequest, $request);
    }

}
