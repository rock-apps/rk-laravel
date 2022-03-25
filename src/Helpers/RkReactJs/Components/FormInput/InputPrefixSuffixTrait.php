<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;


trait InputPrefixSuffixTrait {

    public function setPrefix($value): self
    {
        return $this->setKeyValue(self::prefix, $value);
    }

    public function setSuffix(string $value): self
    {
        return $this->setKeyValue(self::suffix, $value);
    }

}
