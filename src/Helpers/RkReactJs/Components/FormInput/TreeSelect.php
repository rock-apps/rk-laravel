<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class TreeSelect extends FormInputBase
{
    use InputPlaceholderTrait;
    use InputAllowClearTrait;

    public static function create($field, $label = null, array $options = []): self
    {
        $optionsAux = [];
        foreach (array_filter($options) as $o) {
            $optionsAux[] = $o;
        }
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return (new self($field))
            ->setOptions($optionsAux)
            ->setType('tree_select')
            ->setLabel($label);
    }

    private function setOptions(iterable $options): self
    {
        foreach ($options as $option) {
            if (!isset($option['value']) || !$option['value']) {
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade value.');
            }
            if (!isset($option['title']) || !$option['title']) {
                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade title.');
            }
        }

        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this
            ->setKeyValue(self::options, $options);
    }

    public static function buildOption($value, $title, array $children = [], $disabled = false, $props = []): array
    {
        return array_merge(
            ['value' => $value, 'title' => $title, 'children' => $children, 'disabled' => $disabled],
            $props
        );
    }
}
