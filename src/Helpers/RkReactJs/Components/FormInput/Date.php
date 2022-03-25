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
        return (new self($field))->setFormType('datetime')
            ->setLabel($label);
    }

    public static function createDate($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('date')
            ->setLabel($label);
    }

    public static function createDateTimeRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('datetime_range')
            ->setLabel($label);
    }

    public static function createDateRange($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('date_range')
            ->setLabel($label);
    }

}
