<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\WebComponent;

class PageBase
{

    public const MAIN_COMP_INDEX = 'IndexRequest';
    public const MAIN_COMP_FORM = 'StoreRequest';
    public const MAIN_COMP_TAB = 'TabRequest';
    public const MAIN_COMP_LIST_FORM = 'ListFormRequest';

    public string $main_component;


    public function exportToReact()
    {
        $this->validation();

        return [
            'pageHeader' => method_exists($this, 'getPageHeaderValues') ? $this->getPageHeaderValues() : null,
            'form' => method_exists($this, 'getFormValues') ? $this->getFormValues() : null,
            'mainComponent' => $this->main_component,
            'components' => method_exists($this, 'adjustValidationToReact') ? $this->adjustValidationToReact() : null,
            'tableColumns' => isset($this->tableColumns) ? $this->tableColumns->toArray() : [],
            'tableProps' => isset($this->tableProps) ? $this->tableProps : [],
            'tabs' => method_exists($this, 'getTabsValues') ? $this->getTabsValues() : null,
            'morph' => isset($this->tableColumns) ?: null,
        ];
    }

    protected function adjustValidationToReact(): array
    {
        $result = [];

        if (!isset($this->components)) $this->components = collect([]);

        foreach ($this->components as $component) {

            $rule_item = [];
            switch (get_class($component)) {
                case WebComponent::class:
                    $rule_item = $component->exportToReact();
                    break;
                case FormComponent::class:
                    $rule_item = $component->exportToReact($this);
                    break;
            }
            $field = $component->field;

            $result[$field] = $rule_item;
        }

        return $result;
    }

}
