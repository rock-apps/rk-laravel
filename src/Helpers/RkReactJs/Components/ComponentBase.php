<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Convertions;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Modal;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;

class ComponentBase
{
    public const propsToComponent = 'propsToComponent';
    public const rkReactJsShowIf = 'rkReactJsShowIf';
    public const rkReactJsFormula = 'rkReactJsFormula';
    public const rkReactJsDisableIf = 'rkReactJsDisableIf';
    public const rkReactJsHideIf = 'rkReactJsHideIf';
    public const allowClear = 'allowClear';
    public const cols = 'cols';
    public const flex = 'flex';
    public const morph = 'morph';
    public const childComponents = 'childComponents';
    public const decimals = 'decimals';
    public const disabled = 'disabled';
    public const extra = 'extra';
    public const rkStoreOnField = 'rkStoreOnField';
    public const labels = 'labels';
    public const options = 'options';
    public const order = 'order';
    public const placeholder = 'placeholder';
    public const prefix = 'prefix';
    public const propsToInput = 'propsToInput';
    public const propsToFormItem = 'propsToFormItem';
    public const required = 'required';
    public const style = 'style';
    public const rkReactJsConfigOptionType = 'rkReactJsConfigOptionType';
    public const rkReactJsFixParams = 'rkReactJsFixParams';
    public const rkReactJsInitialValue = 'rkReactJsInitialValue';
    public const rkReactJsSelectCustomName = 'rkReactJsSelectCustomName';
    public const rkReactJsFormatType = 'rkReactJsFormatType';
    public const rkReactJsUrl = 'rkReactJsUrl';
    public const rkReactJsHidden = 'rkReactJsHidden';
    public const rkReactJsConfigOptions = 'rkReactJsConfigOptions';
    public const rkReactJsUrlAction = 'rkReactJsUrlAction';
    public const rkReactJsModelKey = 'rkReactJsModelKey';
    public const rkReactJsColumnsList = 'rkReactJsColumnsList';
    public const rkReactJsFilter = 'rkReactJsFilter';
    public const rkReactJsColumnsListSummary = 'rkReactJsColumnsListSummary';
    public const rkReactJsMorphValues = 'rkReactJsMorphValues';
    public const rkReactJsTableActionButtons = 'rkReactJsTableActionButtons';
    public const rkReactJsTableReduxModel = 'rkReactJsTableReduxModel';
    public const rkReactJsRequest = 'rkReactJsRequest';
    public const rkReactFieldToSelect = 'rkReactFieldToSelect';
    public const rkReactDontInitializeValues = 'rkReactDontInitializeValues';
    public const onClick = 'onClick';
    public const styleConditions = 'styleConditions';
    public const rows = 'rows';
    public const showCount = 'showCount';
    public const suffix = 'suffix';
    public const tooltip = 'tooltip';
    public const TYPES = [];
    public Collection $props;
    public string $field;
    public string $type;
    public bool $isRandomField = false;

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }

    public function setComponentStyle(array $value = []): self
    {
        return $this->setPropsToComponent(['style' => $value]);
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public function setType($type): self
    {
        if (!in_array($type, $this::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }

        $this->type = $type;

        $is_random = isset($this->isRandomField) && $this->isRandomField;
        if ($is_random) {
            $field = $this->type . '_' . $this->field;
            $this->field = $field;
        }

        return $this;
    }

    /** @noinspection ReturnTypeCanBeDeclaredInspection */
    public function setField(string $field = '')
    {
        $this->field = $field;

        return $this;
    }

    public function exportToReact(?PageInterface $formData = null): array
    {
        $props = $this->props;

        $field = $this->field;
        $is_random = isset($this->isRandomField) && $this->isRandomField;
        if ($is_random) {
            $field = $this->type . '_' . $this->field;
            $this->field = $field;
        }

        $export = [
            'rk_react_js' => [
                'field' => $field,
                'type' => $this->type,
                'url' => $props->get(self::rkReactJsUrl),
                'formatType' => $props->get(self::rkReactJsFormatType),
                'fixParams' => $props->get(self::rkReactJsFixParams),
                'morphValues' => $props->get(self::rkReactJsMorphValues),
                'customName' => $props->get(self::rkReactJsSelectCustomName),
                'initialValue' => $props->get(self::rkReactJsInitialValue),
                'configOptionType' => $props->get(self::rkReactJsConfigOptionType),
                'configOptions' => $props->get(self::rkReactJsConfigOptions),
                'showIf' => $props->get(self::rkReactJsShowIf),
                'hiddenIf' => $props->get(self::rkReactJsHideIf),
                'disableIf' => $props->get(self::rkReactJsDisableIf),
                'hidden' => $props->get(self::rkReactJsHidden),
                'filter' => $props->get(self::rkReactJsFilter) ? $props->get(self::rkReactJsFilter)->exportToReact($formData) : null,
                'storeOnField' => $props->get(self::rkStoreOnField),
                'urlAction' => $props->get(self::rkReactJsUrlAction),
                'modelKey' => $props->get(self::rkReactJsModelKey),
                'columnsList' => $props->get(self::rkReactJsColumnsList),
                'columnsListSummary' => $props->get(self::rkReactJsColumnsListSummary),
                'tableActionButtons' => $props->get(self::rkReactJsTableActionButtons),
                'modals' => isset($this->modals) ? $this->modals->map(function (Modal $modal) {
                    return $modal->exportToReact();
                }) : [],
                'model' => $props->get(self::rkReactJsTableReduxModel),
                'request' => $props->get(self::rkReactJsRequest),
                'formula' => $props->get(self::rkReactJsFormula),
                'fieldToSelect' => $props->get(self::rkReactFieldToSelect),
                'dontInitializeValues' => $props->get(self::rkReactDontInitializeValues),
            ],
            'props' => $this->props->get(self::propsToComponent),
            'flex' => $props->get(self::flex),
            'col' => $props->get(self::cols),
            'morph' => $props->get(self::morph),
            'onClick' => $props->get(self::onClick),
            'styleConditions' => $props->get(self::styleConditions),
            'columns' => isset($this->columns) ? $this->columns->toArray() : null,
            'actions' => isset($this->actions) ? $this->actions
                ->filter() // Remove elementos em branco ou vazios
                ->map(
                    function (ComponentInterface $c) use ($formData) {
                        return $c->exportToReact($formData);
                    }
                ) : null,
            'childComponents' => $props->get(self::childComponents) ? $props->get(self::childComponents)
                ->filter() // Remove elementos em branco ou vazios
                ->map(
                    function (ComponentInterface $c) use ($formData) {
                        return $c->exportToReact($formData);
                    }
                ) : null,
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
