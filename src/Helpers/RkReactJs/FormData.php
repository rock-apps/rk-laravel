<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormData
{
    const KEYS = [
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
    ];
    const rkReactJsUrl = 'rkReactJsUrl';
    const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    const rkReactJsFixParams = 'rkReactJsFixParams';
    const labels = 'labels';
    const cols = 'cols';
    const prefix = 'prefix';
    const formType = 'formType';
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


    public Collection $items;
    public array $rules;

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->items = collect([]);
    }

    public function addInputSelect($field, $options)
    {
        return $this->add($field, FormData::formType, 'select')
            ->checkOptions($options)
            ->add($field, FormData::options, $options);
    }

    public function add($field, $key, $value)
    {
        $field_array = $this->items->get($field, collect([]));
        $field_array[$key] = $value;
        $this->items[$field] = $field_array;
        return $this;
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

    public function addInputSelectSimpleArray($field, $options)
    {
        $new_options = collect($options)->map(function ($value) {
            return ['id' => $value, 'name' => $value];
        });;
        return $this->add($field, FormData::formType, 'select')
            ->checkOptions($new_options)
            ->add($field, FormData::options, $new_options);
    }

    public function addInputRadio($field, $options)
    {
        $this->checkOptions($options);
        return $this->add($field, FormData::formType, 'select')
            ->add($field, FormData::options, $options);
    }

    public function addInputTextArea($field)
    {
        return $this->add($field, FormData::formType, 'textarea');
    }

    public function addInputFile($field)
    {
        return $this->add($field, FormData::formType, 'file');
    }


    public function addInputSelectBool($field)
    {
        return $this->add($field, FormData::formType, 'select_bool');
    }

    public function addInputDateTime($field)
    {
        return $this->add($field, FormData::formType, 'date_time');
    }

    public function addInputDate($field)
    {
        return $this->add($field, FormData::formType, 'date');
    }

    public function addInputSelectEstateBR($field)
    {
        return $this->add($field, FormData::formType, 'select_state');
    }

    public function addInputZipCode($field)
    {
        return $this->add($field, FormData::formType, 'zipcode');
    }

    public function addInputPhone($field)
    {
        return $this->add($field, FormData::formType, 'phone');
    }

    public function addInputNumber($field, $decimals = 2)
    {
        return $this->add($field, FormData::formType, 'number')
            ->add($field, FormData::prefix, ' ')
            ->add($field, FormData::suffix, ' ')
            ->add($field, FormData::decimals, $decimals);
    }

    public function addInputCurrency($field, $decimals = 2, $prefix = 'R$ ')
    {
        return $this->add($field, FormData::formType, 'currency')
            ->add($field, FormData::prefix, $prefix)
            ->add($field, FormData::suffix, ' ')
            ->add($field, FormData::decimals, $decimals);
    }

    public function addInputSelectAction($field, $url, $custom_name, $fix_params)
    {
        return $this->add('users', FormData::rkReactJsUrl, $url)
            ->add('users', FormData::rkReactJsSelectCustomName, $custom_name)
            ->add('users', FormData::rkReactJsFixParams, $fix_params)
            ->add('users', FormData::formType, 'select_action');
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
                    $value = ['xs' => 24, 'sm' => 24, 'md' => 12, 'lg' => 8, 'order' => 1];
                }
                if ($key === self::labels) {
                    $value = Str::ucfirst(__('validation.attributes.' . $field));
                }
                return $value;
            });

        }
        return $return;

    }

}
