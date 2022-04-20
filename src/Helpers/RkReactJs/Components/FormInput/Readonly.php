<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Readonly extends FormInputBase implements ComponentInterface
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use ComponentHasFormatTypeTrait;

    public static function create($field, $label): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('readonly')
            ->setLabel($label);
    }

}
