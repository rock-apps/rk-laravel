<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Readonly extends FormInputBase implements ComponentInterface
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use ComponentHasFormatTypeTrait;

    const STYLE_DANGER = ['style' => ['color' => 'red']];
    const STYLE_SUCCESS = ['style' => ['color' => 'green']];
    const STYLE_MUTED = ['style' => ['color' => 'grey']];
    const STYLE_WARNING = ['style' => ['color' => 'yellow']];

    public static function create($field, $label, array $props = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('readonly')
            ->setLabel($label)
            ->setPropsToComponent($props);
    }

}
