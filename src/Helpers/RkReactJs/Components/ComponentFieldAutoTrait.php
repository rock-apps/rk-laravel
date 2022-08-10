<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Services\FakerService;

trait ComponentFieldAutoTrait
{
    /** @noinspection ReturnTypeCanBeDeclaredInspection */
    public function setField($field = '')
    {
        $this->field = (string)$field ?: FakerService::randomString(10);
        $this->isRandomField = !$field;
        return $this;
    }
}
