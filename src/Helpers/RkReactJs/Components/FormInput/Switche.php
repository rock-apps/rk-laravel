<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

class Switche extends FormInputBase
{

    public static function create($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('switch')
            ->setInitialValue(false)
            ->setLabel($label);
    }

}
