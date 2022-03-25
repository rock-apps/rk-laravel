<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Input extends FormInputBase implements ComponentInterface
{
    use InputPrefixSuffixTrait;
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public function setShowCount($value): self
    {
        return $this->setKeyValue(self::showCount, $value);
    }

    public static function createTextArea($field, $minRows = 3, $maxRows = 6, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('textarea')
            ->setPropsToInput('autoSize', ['minRows' => $minRows, 'maxRows' => $maxRows])
            ->setLabel($label);
    }

    public static function createString($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('string')
            ->setLabel($label);
    }

    public static function createId($field, $label = 'Código', $disabled = false): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('string')
            ->setLabel($label)
            ->setColsTiny()
            ->setDisabled($disabled);
    }

    public static function createZipCode($field, $label = 'CEP'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('zipcode')
            ->setLabel($label);
    }

    public static function createDocument($field, $label = 'Documento (CPF/CNPJ)'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('document')
            ->setLabel($label);
    }

    public static function createDocumentCPF($field, $label = 'CPF'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('cpf')
            ->setLabel($label);
    }

    public static function createDocumentCNPJ($field, $label = 'CNPJ'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('cnpj')
            ->setLabel($label);
    }

    public static function createPhone($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('phone')
            ->setLabel($label);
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

    public static function createPassword($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setFormType('password')
            ->setLabel($label);
    }
}
