<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use function collect;

class Number extends FormInputBase implements ComponentInterface
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public function setDecimals($value): self
    {
        return $this->setKeyValue(self::decimals, $value);
    }

    public static function createNumber($field, $decimals = 2, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('number')
            ->setKeyValue(self::prefix, '')
            ->setKeyValue(self::suffix, '')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createCurrency($field, $decimals = 2, $prefix = 'R$ ', $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('currency')
            ->setKeyValue(self::prefix, $prefix)
            ->setKeyValue(self::suffix, ' ')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createInputId($field, $label = 'Código', $disabled = false): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('string')
            ->setLabel($label)
            ->setColsTiny()
            ->setDisabled($disabled);
    }

}
