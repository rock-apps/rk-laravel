<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Convertions;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class ComponentBase
{
    const propsToComponent = 'propsToComponent';
    const rkReactJsShowIf = 'rkReactJsShowIf';
    const rkReactJsFormula = 'rkReactJsFormula';
    const rkReactJsDisableIf = 'rkReactJsDisableIf';
    const rkReactJsHideIf = 'rkReactJsHideIf';
    const allowClear = 'allowClear';
    const cols = 'cols';
    const morph = 'morph';
    const childComponents = 'childComponents';
    const decimals = 'decimals';
    const disabled = 'disabled';
    const extra = 'extra';
    const rkStoreOnField = 'rkStoreOnField';
    const labels = 'labels';
    const options = 'options';
    const order = 'order';
    const placeholder = 'placeholder';
    const prefix = 'prefix';
    const propsToInput = 'propsToInput';
    const propsToFormItem = 'propsToFormItem';
    const required = 'required';
    const style = 'style';
    const rkReactJsConfigOptionType = 'rkReactJsConfigOptionType';
    const rkReactJsFixParams = 'rkReactJsFixParams';
    const rkReactJsInitialValue = 'rkReactJsInitialValue';
    const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    const rkReactJsFormatType = 'rkReactJsFormatType';
    const rkReactJsUrl = 'rkReactJsUrl';
    const rkReactJsHidden = 'rkReactJsHidden';
    const rkReactJsConfigOptions = 'rkReactJsConfigOptions';
    const rkReactJsUrlAction = 'rkReactJsUrlAction';
    const rkReactJsModelKey = 'rkReactJsModelKey';
    const rkReactJsColumnsList = 'rkReactJsColumnsList';
    const rkReactJsTableActionButtons = 'rkReactJsTableActionButtons';
    const rkReactJsRequest = 'rkReactJsRequest';
    const rows = 'rows';
    const showCount = 'showCount';
    const suffix = 'suffix';
    const tooltip = 'tooltip';

    public const TYPES = [];

    public Collection $props;
    public string $field;
    public string $type;

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public function setType($type)
    {
        if (!in_array($type, $this::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }
        $this->type = $type;
        return $this;
    }

    public function setField(string $field = '')
    {
        $this->field = $field;
        return $this;
    }

    public function exportToReact(?PageInterface $formData = null): array
    {
        $props = $this->props;
        $export = [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $this->type,
                'url' => $props->get(self::rkReactJsUrl),
                'formatType' => $props->get(self::rkReactJsFormatType),
                'fixParams' => $props->get(self::rkReactJsFixParams),
                'customName' => $props->get(self::rkReactJsSelectCustomName),
                'initialValue' => $props->get(self::rkReactJsInitialValue),
                'configOptionType' => $props->get(self::rkReactJsConfigOptionType),
                'configOptions' => $props->get(self::rkReactJsConfigOptions),
                'showIf' => $props->get(self::rkReactJsShowIf),
                'hiddenIf' => $props->get(self::rkReactJsHideIf),
                'disableIf' => $props->get(self::rkReactJsDisableIf),
                'hidden' => $props->get(self::rkReactJsHidden),
                'storeOnField' => $props->get(self::rkStoreOnField),
                'urlAction' => $props->get(self::rkReactJsUrlAction),
                'modelKey' => $props->get(self::rkReactJsModelKey),
                'columnsList' => $props->get(self::rkReactJsColumnsList),
                'tableActionButtons' =>$props->get(self::rkReactJsTableActionButtons),
                'request' =>$props->get(self::rkReactJsRequest),
                'formula' =>$props->get(self::rkReactJsFormula),
            ],
            'props' => $this->props->get(self::propsToComponent),
            'col' => $props->get(self::cols),
            'morph' => $props->get(self::morph),
            'columns' => isset($this->columns) ? $this->columns->toArray() : null,
            'childComponents' => $props->get(self::childComponents) ? $props->get(self::childComponents)->map(function (ComponentInterface $c) use ($formData) {
                return $c->exportToReact($formData);
            }) : null,
            'input' => [
                'prefix' => $props->get(self::prefix),
                'suffix' => $props->get(self::suffix),
                'disabled' => $props->get(self::disabled),
                'allowClear' => $props->get(self::allowClear),
                'showCount' => $props->get(self::showCount),
                'placeholder' => $props->get(self::placeholder),
                'options' => $props->get(self::options),
                'precision' => $props->get(self::decimals),
                'rows' => $props->get(self::rows),
            ],
            'formItem' => [
                'required' => $props->get(self::required),
                'tooltip' => $props->get(self::tooltip),
                'label' => $props->get(self::labels),
                'extra' => $props->get(self::extra), // Texto muted
                'rules' => []
            ],
        ];

        $export['input'] = array_merge($export['input'], $props->get(self::propsToInput, []));

        $export['formItem'] = array_merge($export['formItem'], $props->get(self::propsToFormItem, []));

        return Convertions::filterNotNull($export);
    }
}
