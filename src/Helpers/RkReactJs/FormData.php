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
        'cpf',
        'cnpj',
        'checkbox',
        'document',
        'divider',
        'number',
        'perc',
        'currency',
        'date',
        'datetime',
        'password',
        'html',
        'phone',
        'radio',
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
    /** @var \Callable $renderLabel */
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

    public function setRkReactJsUrl($field, $value): self
    {
        return $this->setKeyValue($field, self::rkReactJsUrl, $value);
    }

    public function setKeyValue($field, $key, $value): self
    {
        if (!in_array($field, $this->fields))
            throw new ResourceException("O campo $field não foi declarado nas rules");

        $field_array = $this->items->get($field, collect([]));
        $field_array[$key] = $value;
        $this->items[$field] = $field_array;
        return $this;
    }

    public function setRkReactJsInitialValue($field, $value): self
    {
        return $this->setKeyValue($field, self::rkReactJsInitialValue, $value);
    }

    public function setRkReactJsSelectCustomName($field, $value): self
    {
        return $this->setKeyValue($field, self::rkReactJsSelectCustomName, $value);
    }

    public function setRkReactJsFixParams($field, $value): self
    {
        return $this->setKeyValue($field, self::rkReactJsFixParams, $value);
    }

    public function setHiddenInput($field, $value): self
    {
        return $this->addPropsToFormItem($field, 'hidden', $value);
    }

    public function addPropsToFormItem($field, $prop, $value): self
    {
        return $this->setKeyValue($field, FormData::propsToFormItem, [$prop => $value]);
    }

    public function setColsFullWidth($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 24, 24, $order);
    }

    public function setCols($field, $xs = 24, $sm = 24, $md = 12, $lg = 8, $order = 1): self
    {
        return $this->setKeyValue($field, self::cols, ['xs' => $xs, 'sm' => $sm, 'md' => $md, 'lg' => $lg, 'order' => $order]);
    }

    public function setColsLarge($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 20, 20, $order);
    }

    public function setColsMediumLarge($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 16, 16, $order);
    }

    public function setColsMedium($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 12, 12, $order);
    }

    public function setColsMediumSmall($field, $order = 1): self
    {
        return $this->setCols($field, 6, 6, 10, 10, $order);
    }

    public function setColsSmall($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 6, 6, $order);
    }

    public function setColsExtraSmall($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 4, 4, $order);
    }

    public function setColsTiny($field, $order = 1): self
    {
        return $this->setCols($field, 24, 24, 2, 2, $order);
    }

    public function setPrefix($field, $value): self
    {
        return $this->setKeyValue($field, self::prefix, $value);
    }

    public function setSuffix(string $field, string $value): self
    {
        return $this->setKeyValue($field, self::suffix, $value);
    }

    public function setOrder($field, $value): self
    {
        return $this->setKeyValue($field, self::order, $value);
    }

    public function setDisabled($field, $value): self
    {
        return $this->setKeyValue($field, self::disabled, $value);
    }

    public function setAllowClear($field, $value): self
    {
        return $this->setKeyValue($field, self::allowClear, $value);
    }

    public function setShowCount($field, $value): self
    {
        return $this->setKeyValue($field, self::showCount, $value);
    }

    public function setTooltip($field, $value): self
    {
        return $this->setKeyValue($field, self::tooltip, $value);
    }

    public function setPlaceholder($field, $value): self
    {
        return $this->setKeyValue($field, self::placeholder, $value);
    }

    public function setExtra($field, $value): self
    {
        return $this->setKeyValue($field, self::extra, $value);
    }

    public function setDecimals($field, $value): self
    {
        return $this->setKeyValue($field, self::decimals, $value);
    }

    /**
     * Esse função sobrescreve todas as label
     *
     * @param callable $function
     * @return $this
     */
    public function setRenderLabel(callable $function): self
    {
        $this->renderLabel = $function;
        return $this;
    }

    public function addInputSelectSimpleArray($field, $options,$label=null): self
    {
        return $this->setFormType($field, 'select')
            ->setOptions($field, collect($options)->map(function ($value) {
                return ['id' => $value, 'name' => $value];
            }))
            ->setLabel($field, $label);
    }

    public function setLabel($field, $value): self
    {
        return $this->setKeyValue($field, self::labels, $value);
    }

    public function setOptions($field, $options): self
    {
        return $this
            ->checkOptions($options)
            ->setKeyValue($field, self::options, $options);
    }

    private function checkOptions($options): self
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

    public function setFormType($field, $value): self
    {
        if (!in_array($value, self::FORM_TYPES)) {
            throw new ResourceException("Tipo de campo (FormType) inválido: $value");
        }
        return $this->setKeyValue($field, self::formType, $value);
    }

    public function addInputRadio($field, $options, $label = null): self
    {
        $radio_options = [];
        foreach ($options as $item) {
            $radio_options[] = [
                'value' => $item['id'],
                'label' => $item['name'],
                'disable' => $item['disabled'],
            ];
        }

        return $this->setFormType($field, 'radio')
            ->setKeyValue($field, self::options, $radio_options)
            ->setLabel($field, $label);
    }

    public function addInputTextArea($field, $minRows = 3, $maxRows = 6, $label = null): self
    {
        return $this->setFormType($field, 'textarea')
            ->addPropsToInput($field, 'autoSize', ['minRows' => $minRows, 'maxRows' => $maxRows])
            ->setLabel($field, $label);
    }

    public function addPropsToInput($field, $prop, $value): self
    {
        return $this->setKeyValue($field, FormData::propsToInput, [$prop => $value]);
    }

    public function addInputFile($field, $label = null): self
    {
        return $this->setFormType($field, 'file')
            ->setLabel($field, $label);
    }

    public function addInputString($field, $label = null): self
    {
        return $this->setFormType($field, 'string')
            ->setLabel($field, $label);
    }

    public function addInputCheckbox($field, $content, $label = null): self
    {
        return $this->setFormType($field, 'checkbox')
            ->addPropsToInput($field, 'children', $content)
            ->setLabel($field, $label);
    }

    public function addDivider($field, $text = null, $orientation = 'center', $plain = true, $dashed = false, $className = null, $orientationMargin = null): self
    {
        return $this->setFormType($field, 'divider')
            ->setKeyValue($field, FormData::propsToInput, [
                'orientation' => $orientation,
                'dashed' => $dashed,
                'plain' => $plain,
                'className' => $className,
                'children' => $text,
                'orientationMargin' => $orientationMargin,
            ])
            ->setColsFullWidth($field);
    }

    public function addInputPassword($field, $label = null): self
    {
        return $this->setFormType($field, 'password')
            ->setLabel($field, $label);
    }

    public function addInputSwitch($field, $label = null): self
    {
        return $this->setFormType($field, 'switch')
            ->setLabel($field, $label);
    }
    public function addInputHtml($field, $label = null): self
    {
        return $this->setFormType($field, 'html')
            ->setLabel($field, $label);
    }

    public function addInputSelectBool($field, $label = null): self
    {
        return $this->setFormType($field, 'select_bool')
            ->setLabel($field, $label);
    }

    public function addInputDateTime($field, $label = null): self
    {
        return $this->setFormType($field, 'datetime')
            ->setLabel($field, $label);
    }

    public function addInputDate($field, $label = null): self
    {
        return $this->setFormType($field, 'date')
            ->setLabel($field, $label);
    }

    public function addInputSelectEstateBR($field, $label = null): self
    {
        return $this->addInputSelect($field, [
            ['id' => 'RJ', 'name' => 'Rio de Janeiro'],
            ['id' => 'SP', 'name' => 'São Paulo'],
        ], 'select')
            ->setLabel($field, $label);
    }

    public function addInputSelect($field, $options, $label = null): self
    {
        return $this->setFormType($field, 'select')
            ->checkOptions($options)
            ->setOptions($field, $options)
            ->setLabel($field, $label);
    }

    public function addInputZipCode($field, $label = 'CEP'): self
    {
        return $this->setFormType($field, 'zipcode')
            ->setLabel($field, $label);
    }

    public function addInputDocument($field, $label = 'Documento (CPF/CNPJ)'): self
    {
        return $this->setFormType($field, 'document')
            ->setLabel($field, $label);
    }
    public function addInputDocumentCPF($field, $label = 'CPF'): self
    {
        return $this->setFormType($field, 'cpf')
            ->setLabel($field, $label);
    }
    public function addInputDocumentCNPJ($field, $label = 'CNPJ'): self
    {
        return $this->setFormType($field, 'cnpj')
            ->setLabel($field, $label);
    }

    public function addInputPhone($field, $label = null): self
    {
        return $this->setFormType($field, 'phone')
            ->setLabel($field, $label);
    }

    public function addInputNumber($field, $decimals = 2, $label = null): self
    {
        return $this->setFormType($field, 'number')
            ->setKeyValue($field, FormData::prefix, ' ')
            ->setKeyValue($field, FormData::suffix, ' ')
            ->setKeyValue($field, FormData::decimals, $decimals)
            ->setLabel($field, $label);
    }

    public function addInputCurrency($field, $decimals = 2, $prefix = 'R$ ', $label = null): self
    {
        return $this->setFormType($field, 'currency')
            ->setKeyValue($field, FormData::prefix, $prefix)
            ->setKeyValue($field, FormData::suffix, ' ')
            ->setKeyValue($field, FormData::decimals, $decimals)
            ->setLabel($field, $label);
    }

    /**
     * @param $field
     * @param $url
     * @param string $custom_name É a propriedade que será exibida no render. Se não passar, o front utilizará 'name'
     * @param $fix_params
     * @param $label
     * @return $this
     */
    public function addInputSelectAction($field, $url, $custom_name_render, $fix_params, $label = null): self
    {
        return $this->setKeyValue($field, FormData::rkReactJsUrl, $url)
            ->setKeyValue($field, FormData::rkReactJsSelectCustomName, $custom_name_render)
            ->setKeyValue($field, FormData::rkReactJsFixParams, $fix_params)
            ->setFormType($field, 'select_action')
            ->setLabel($field, $label);
    }

    public function addInputSelectActionMultiple($field, $url, $custom_name, $fix_params, $label = null): self
    {
        return $this->setKeyValue($field, FormData::rkReactJsUrl, $url)
            ->setKeyValue($field, FormData::rkReactJsSelectCustomName, $custom_name)
            ->setKeyValue($field, FormData::rkReactJsFixParams, $fix_params)
            ->setFormType($field, 'select_action_multiple')
            ->setLabel($field, $label);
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
