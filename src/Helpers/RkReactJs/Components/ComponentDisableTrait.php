<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentDisableTrait
{

    public function setDisableIf($conditional_value, array $values): self
    {
        return $this->setKeyValue(self::rkReactJsDisableIf, ['field' => $conditional_value, 'value' => $values]);
    }

}