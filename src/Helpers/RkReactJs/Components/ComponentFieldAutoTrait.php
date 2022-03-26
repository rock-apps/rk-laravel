<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Services\FakerService;

trait ComponentFieldAutoTrait
{

    public function setField(?string $field = '')
    {
        $this->field = $field ?: FakerService::randomString(10);
        return $this;
    }
}
