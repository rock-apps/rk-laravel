<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormData
{
    const KEYS = [
        self::rkReactJsInitialValue,
        self::rkReactJsUrl,
        self::rkReactJsSelectCustomName,
        self::rkReactJsFixParams,
        self::labels,
        self::cols,
        self::prefix,
        self::formType,
        self::options,
        self::suffix,
        self::order,
        self::disabled,
        self::allowClear,
        self::showCount,
        self::tooltip,
        self::placeholder,
        self::decimals,
        self::extra,
        self::propsToFormItem,
        self::propsToInput,
    ];
    const rkReactJsUrl = 'rkReactJsUrl';
    const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    const rkReactJsFixParams = 'rkReactJsFixParams';
    const rkReactJsInitialValue = 'rkReactJsInitialValue';
    const labels = 'labels';
    const cols = 'cols';
    const prefix = 'prefix';
    const formType = 'formType';
    const propsToInput = 'propsToInput';
    const propsToFormItem = 'propsToFormItem';
    const options = 'options';
    const suffix = 'suffix';
    const order = 'order';
    const disabled = 'disabled';
    const allowClear = 'allowClear';
    const showCount = 'showCount';
    const tooltip = 'tooltip';
    const placeholder = 'placeholder';
    const extra = 'extra';
    const decimals = 'decimals';

    const FORM_TYPES = [
        'divider',
        'number',
        'perc',
        'currency',
        'date',
        'date_time',
        'password',
        'phone',
        'select',
        'select_action',
        'select_bool',
        'select_action_multiple',
        'string',
        'switch',
        'textarea',
        'zipcode',
    ];

    public Collection $items;
    public array $rules;
    public array $fields;
    public $renderLabel;

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->fields = array_keys($rules);
        $this->items = collect([]);
        $this->renderLabel = null;
//            function ($value) {
//            return Str::ucfirst($value);
//        };
    }

    public static function buildSelectOption($id, $name, $disabled = false, $className = null)
    {
        return ['id' => $id, 'name' => $name, 'disabled' => $disabled, 'className' => $className];
    }

    public function setRkReactJsUrl($field, $value)
    {
        return $this->setKeyValue($field, self::rkReactJsUrl, $value);
    }

    public function setKeyValue($field, $key, $value)
    {
        if (!in_array($field, $this->fields))
            throw new ResourceException("O campo $field não foi declarado nas rules");

        $field_array = $this->items->get($field, collect([]));
        $field_array[$key] = $value;
        $this->items[$field] = $field_array;
        return $this;
    }

    public function setRkReactJsInitialValue($field, $value)
    {
        return $this->setKeyValue($field, self::rkReactJsInitialValue, $value);
    }

    public function setRkReactJsSelectCustomName($field, $value)
    {
        return $this->setKeyValue($field, self::rkReactJsSelectCustomName, $value);
    }

    public function setRkReactJsFixParams($field, $value)
    {
        return $this->setKeyValue($field, self::rkReactJsFixParams, $value);
    }

    public function setLabel($field, $value)
    {
        return $this->setKeyValue($field, self::labels, $value);
    }

    public function setHiddenInput($field, $value)
    {
        return $this->addPropsToFormItem($field, 'hidden', $value);
    }

    public function addPropsToFormItem($field, $prop, $value)
    {
        return $this->setKeyValue($field, FormData::propsToFormItem, [$prop => $value]);
    }

    public function setColsFullWidth($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 24, 24, $order);
    }

    public function setCols($field, $xs = 24, $sm = 24, $md = 12, $lg = 8, $order = 1)
    {
        return $this->setKeyValue($field, self::cols, ['xs' => $xs, 'sm' => $sm, 'md' => $md, 'lg' => $lg, 'order' => $order]);
    }

    public function setColsLarge($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 20, 20, $order);
    }

    public function setColsMediumLarge($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 16, 16, $order);
    }

    public function setColsMedium($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 12, 12, $order);
    }

    public function setColsMediumSmall($field, $order = 1)
    {
        return $this->setCols($field, 6, 6, 10, 10, $order);
    }

    public function setColsSmall($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 6, 6, $order);
    }

    public function setColsExtraSmall($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 4, 4, $order);
    }

    public function setColsTiny($field, $order = 1)
    {
        return $this->setCols($field, 24, 24, 2, 2, $order);
    }

    public function setPrefix($field, $value)
    {
        return $this->setKeyValue($field, self::prefix, $value);
    }

    public function setSuffix(string $field, string $value)
    {
        return $this->setKeyValue($field, self::suffix, $value);
    }

    public function setOrder($field, $value)
    {
        return $this->setKeyValue($field, self::order, $value);
    }

    public function setDisabled($field, $value)
    {
        return $this->setKeyValue($field, self::disabled, $value);
    }

    public function setAllowClear($field, $value)
    {
        return $this->setKeyValue($field, self::allowClear, $value);
    }

    public function setShowCount($field, $value)
    {
        return $this->setKeyValue($field, self::showCount, $value);
    }

    public function setTooltip($field, $value)
    {
        return $this->setKeyValue($field, self::tooltip, $value);
    }

    public function setPlaceholder($field, $value)
    {
        return $this->setKeyValue($field, self::placeholder, $value);
    }

    public function setExtra($field, $value)
    {
        return $this->setKeyValue($field, self::extra, $value);
    }

    public function setDecimals($field, $value)
    {
        return $this->setKeyValue($field, self::decimals, $value);
    }

    /**
     * Esse função sobrescreve todas as label
     *
     * @param callable $function
     * @return $this
     */
    public function setRenderLabel(callable $function)
    {
        $this->renderLabel = $function;
        return $this;
    }

    public function addInputSelectSimpleArray($field, $options)
    {
        return $this->setFormType($field, 'select')
            ->setOptions($field, collect($options)->map(function ($value) {
                return ['id' => $value, 'name' => $value];
            }));
    }

    public function setOptions($field, $options)
    {
        return $this
            ->checkOptions($options)
            ->setKeyValue($field, self::options, $options);
    }

    private function checkOptions($options)
    {
//        if (!is_iterable($options) ) throw new ResourceException('Opções inválidas. Precisa ser um array ou collection.');
//        foreach ($options as $option) {
//            if (!isset($options['id']) || !$options['id'])
//                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade id.');
//            if (!isset($options['name']) || !$options['name'])
//                throw new ResourceException('Opções inválidas. A opção precisa ter uma propriedade name.');
//        }
        return $this;
    }

    public function setFormType($field, $value)
    {
        if (!in_array($value, self::FORM_TYPES)) {
            throw new ResourceException("Tipo de campo (FormType) inválido: $value");
        }
        return $this->setKeyValue($field, self::formType, $value);
    }

    public function addInputRadio($field, $options)
    {
        return $this->setFormType($field, 'select')
            ->setOptions($field, $options);
    }

    public function addInputTextArea($field, $minRows = 3, $maxRows = 6)
    {
        return $this->setFormType($field, 'textarea')
            ->addPropsToInput($field, 'autoSize', ['minRows' => $minRows, 'maxRows' => $maxRows]);
    }

    public function addPropsToInput($field, $prop, $value)
    {
        return $this->setKeyValue($field, FormData::propsToInput, [$prop => $value]);
    }

    public function addInputFile($field)
    {
        return $this->setFormType($field, 'file');
    }

    public function addInputString($field)
    {
        return $this->setFormType($field, 'string');
    }

    public function addDivider($field, $text = null, $orientation = 'center', $plain = true, $dashed = false, $className = null, $orientationMargin = null)
    {
        return $this->setFormType($field, 'divider')
            ->setKeyValue($field, FormData::propsToInput, [
                'orientation' => $orientation,
                'dashed' => $dashed,
                'plain' => $plain,
                'className' => $className,
                'children' => $text,
                'orientationMargin' => $orientationMargin,
            ]);
    }

    public function addInputPassword($field)
    {
        return $this->setFormType($field, 'password');
    }

    public function addInputSwitch($field)
    {
        return $this->setFormType($field, 'switch');
    }

    public function addInputSelectBool($field)
    {
        return $this->setFormType($field, 'select_bool');
    }

    public function addInputDateTime($field)
    {
        return $this->setFormType($field, 'date_time');
    }

    public function addInputDate($field)
    {
        return $this->setFormType($field, 'date');
    }

    public function addInputSelectEstateBR($field)
    {
        return $this->addInputSelect($field, [
            ['id' => 'RJ', 'name' => 'Rio de Janeiro'],
            ['id' => 'SP', 'name' => 'São Paulo'],
        ], 'select');
    }

    public function addInputSelect($field, $options)
    {
        return $this->setFormType($field, 'select')
            ->checkOptions($options)
            ->setOptions($field, $options);
    }

    public function addInputZipCode($field)
    {
        return $this->setFormType($field, 'zipcode');
    }

    public function addInputPhone($field)
    {
        return $this->setFormType($field, 'phone');
    }

    public function addInputNumber($field, $decimals = 2)
    {
        return $this->setFormType($field, 'number')
            ->setKeyValue($field, FormData::prefix, ' ')
            ->setKeyValue($field, FormData::suffix, ' ')
            ->setKeyValue($field, FormData::decimals, $decimals);
    }

    public function addInputCurrency($field, $decimals = 2, $prefix = 'R$ ')
    {
        return $this->setFormType($field, 'currency')
            ->setKeyValue($field, FormData::prefix, $prefix)
            ->setKeyValue($field, FormData::suffix, ' ')
            ->setKeyValue($field, FormData::decimals, $decimals);
    }

    public function addInputSelectAction($field, $url, $custom_name, $fix_params)
    {
        return $this->setKeyValue('users', FormData::rkReactJsUrl, $url)
            ->setKeyValue('users', FormData::rkReactJsSelectCustomName, $custom_name)
            ->setKeyValue('users', FormData::rkReactJsFixParams, $fix_params)
            ->setFormType('users', 'select_action');
    }

    public function addInputSelectActionMultiple($field, $url, $custom_name, $fix_params)
    {
        return $this->setKeyValue('users', FormData::rkReactJsUrl, $url)
            ->setKeyValue('users', FormData::rkReactJsSelectCustomName, $custom_name)
            ->setKeyValue('users', FormData::rkReactJsFixParams, $fix_params)
            ->setFormType('users', 'select_action_multiple');
    }

    public function toArray(): array
    {
        $items = $this->items;
        $return = [];

        foreach (self::KEYS as $key) {

            $return[$key] = collect($this->rules)->map(function ($item, $field) use ($items, $key) {
                $field_array = $items->get($field, collect([]));
                $value = $field_array->get($key, null);

                if ($key === self::cols && !$value) {
                    $value = ['xs' => 24, 'sm' => 24, 'md' => 12, 'lg' => 6, 'order' => 1];
                }
                if ($key === self::labels) {
                    $renderLabelFn = $this->renderLabel;
                    if ($renderLabelFn) {
                        $value = $renderLabelFn($field, $value);
                    }

//                    $value = Str::ucfirst(__('validation.attributes.' . $field));
                }
                return $value;
            });

        }
        return $return;

    }

}
