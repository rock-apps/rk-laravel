<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Checkbox extends FormInputBase implements ComponentInterface
{
    public static function create($field, $content, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('checkbox')
            ->setPropsToInput('children', $content)
            ->setLabel($label);
    }

}
