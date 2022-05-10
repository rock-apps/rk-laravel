<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Number extends FormInputBase implements ComponentInterface
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public static function createNumber($field, $decimals = 2, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('number')
            ->setKeyValue(self::prefix, '')
            ->setKeyValue(self::suffix, '')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createPercentual($field, $decimals = 2, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('perc')
            ->setKeyValue(self::prefix, '')
            ->setKeyValue(self::suffix, '%')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createCurrency($field, $label = null, $decimals = 2, $prefix = 'R$ '): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('currency')
            ->setKeyValue(self::prefix, $prefix)
            ->setKeyValue(self::suffix, ' ')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label);
    }

    public static function createInputId($field, $label = 'Código', $disabled = false): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('string')
            ->setLabel($label)
            ->setColsTiny()
            ->setDisabled($disabled);
    }

    public function setDecimals($value): self
    {
        return $this->setKeyValue(self::decimals, $value);
    }

}
