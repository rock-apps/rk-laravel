<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Services\FakerService;

trait ComponentFieldAutoTrait
{

    public function setField(string $field = '')
    {
        $this->field = $field ?: FakerService::randomString(10);
        return $this;
    }
}
