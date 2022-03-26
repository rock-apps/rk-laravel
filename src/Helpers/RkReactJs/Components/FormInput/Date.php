<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Date extends FormInputBase implements ComponentInterface
{
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public static function createDateTime($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('datetime')
            ->setLabel($label);
    }

    public static function createDate($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('date')
            ->setLabel($label);
    }

    public static function createDateTimeRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('datetime_range')
            ->setLabel($label);
    }

    public static function createDateRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('date_range')
            ->setLabel($label);
    }

}
