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
        return (new self($field))->setType('textarea')
            ->setPropsToInput('autoSize', ['minRows' => $minRows, 'maxRows' => $maxRows])
            ->setLabel($label);
    }

    public static function createString($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('string')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createId($field, $label = 'Código', $disabled = false): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('string')
            ->setLabel($label)
            ->setColsTiny()
            ->setDisabled($disabled);
    }

    public static function createZipCode($field, $label = 'CEP'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('zipcode')
            ->setLabel($label)
            ->setColsExtraSmall();
    }

    public static function createDocument($field, $label = 'Documento (CPF/CNPJ)'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('document')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createDocumentCPF($field, $label = 'CPF'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('cpf')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createDocumentCNPJ($field, $label = 'CNPJ'): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('cnpj')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createPhone($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('phone')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createNumber($field, $decimals = 2, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('number')
            ->setKeyValue(self::prefix, '')
            ->setKeyValue(self::suffix, '')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label)
            ->setColsExtraSmall();
    }

    public static function createCurrency($field, $decimals = 2, $prefix = 'R$ ', $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('currency')
            ->setKeyValue(self::prefix, $prefix)
            ->setKeyValue(self::suffix, ' ')
            ->setKeyValue(self::decimals, $decimals)
            ->setLabel($label)
            ->setColsExtraSmall();
    }

    public static function createPassword($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('password')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createColorPicker($field, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('color_picker')
            ->setLabel($label)
            ->setColsSmall();
    }

    public static function createGoogleAddressAutoComplete($field, $label = 'Digite o Endereço', array $custom_inputs = []): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))->setType('google_address_autocomplete')
            ->setLabel($label)
            ->setPropsToInput('custom_inputs', $custom_inputs ?: [
                'route' => 'street',
                'street_number' => 'number',
                'subpremise' => 'complement',
                'sublocality_level_1' => 'district',
                'administrative_area_level_2' => 'city',
                'administrative_area_level_1' => 'state',
                'postal_code' => 'zipcode',
                'country' => 'country',
                'lat' => 'lat',
                'lng' => 'lng',
            ])
            ->setColsMedium();
    }
}
