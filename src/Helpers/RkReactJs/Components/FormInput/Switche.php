<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Switche extends FormInputBase implements ComponentInterface
{

    public static function create($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('switch')
            ->setLabel($label);
    }

}
