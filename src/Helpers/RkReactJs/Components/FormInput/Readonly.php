<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormatTypeTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFormula;

class Readonly extends FormInputBase
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use ComponentHasFormatTypeTrait;
    use ComponentHasFormula;

    public const STYLE_DANGER = ['style' => ['color' => 'red']];
    public const STYLE_SUCCESS = ['style' => ['color' => 'green']];
    public const STYLE_MUTED = ['style' => ['color' => 'grey']];
    public const STYLE_WARNING = ['style' => ['color' => 'yellow']];

    public static function create($field, $label, array $props = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('readonly')
            ->setLabel($label)
            ->setPropsToComponent($props);
    }

}
