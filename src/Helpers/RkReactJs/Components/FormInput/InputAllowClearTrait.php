<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;


trait InputAllowClearTrait {

    public function setAllowClear($value): self
    {
        return $this->setKeyValue(self::allowClear, $value);
    }


}
