<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Radio extends FormInputBase implements ComponentInterface
{
    public static function buildOption($id, $name, $disabled = false)
    {
        return ['value' => $id, 'label' => $name, 'disabled' => $disabled];
    }

    public static function createRadio($field, iterable $options, $label = null): self
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->checkOptions($options)
            ->setType('radio')
            ->setKeyValue(self::options, $options)
            ->setLabel($label);
    }

    public function checkOptions(iterable $options = []): self
    {
        foreach ($options as $option) {
            if (!isset($option['value']) || !$option['value'])
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade value.');
            if (!isset($option['label']) || !$option['label'])
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade name.');
        }
        return $this;
    }
}
