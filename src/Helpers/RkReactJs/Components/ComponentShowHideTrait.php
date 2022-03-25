<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

trait ComponentShowHideTrait
{

    public function setShowIf($conditional_value, array $values): self
    {
        return $this->setKeyValue(self::rkReactJsShowIf, ['field' => $conditional_value, 'value' => $values]);
    }

    public function setHideIf($conditional_value, array $values): self
    {
        return $this->setKeyValue(self::rkReactJsHideIf, ['field' => $conditional_value, 'value' => $values]);
    }

}