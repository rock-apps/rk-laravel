<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\FormInputBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\KpiComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

class PageBase
{

    public const MAIN_COMP_INDEX = 'IndexRequest';
    public const MAIN_COMP_FORM = 'StoreRequest';
    public const MAIN_COMP_TAB = 'TabRequest';
    public const MAIN_COMP_LIST_FORM = 'ListFormRequest';
    public const MAIN_COMP_DASHBOARD = 'DashboardRequest';
    public const MAIN_COMP_CALENDAR = 'CalendarRequest';

    public string $main_component;


    public function exportToReact()
    {
        $this->validation();

        return [
            'pageHeader' => method_exists($this, 'getPageHeaderValues') ? $this->getPageHeaderValues() : null,
            'form' => method_exists($this, 'getFormValues') ? $this->getFormValues() : null,
            'mainComponent' => $this->main_component,
            'components' => method_exists($this, 'adjustValidationToReact') ? $this->adjustValidationToReact() : null,
            'table' => isset($this->tableColumns) ?  $this->tableColumns->toArray() : [],
            'tabs' => method_exists($this, 'getTabsValues') ? $this->getTabsValues() : null,
            'morph' => isset($this->morphValues) ?$this->morphValues: null,
        ];
    }

    protected function adjustValidationToReact(): array
    {
        $result = [];

        if (!isset($this->components)) $this->components = collect([]);

        foreach ($this->components as $component) {

            $rule_item = [];
            switch (get_class($component)) {
                case FormInputBase::class:
                    $rule_item = $component->exportToReact($this);
                    break;
                case WebComponentBase::class:
                case KpiComponent::class:
                default:
                    $rule_item = $component->exportToReact();
                    break;
            }
            $field = $component->field;

            $result[$field] = $rule_item;
        }

        return $result;
    }

}
