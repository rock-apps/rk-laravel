<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Dynamic extends FormInputBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    public static function create($field, array $components = [], array $props = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setChildComponents($components)
            ->setFormType('dynamic');
    }

}
