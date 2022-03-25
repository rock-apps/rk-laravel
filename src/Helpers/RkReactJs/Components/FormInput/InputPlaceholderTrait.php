<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;


trait InputPlaceholderTrait {

    public function setPlaceholder($value): self
    {
        return $this->setKeyValue(self::placeholder, $value);
    }

}
