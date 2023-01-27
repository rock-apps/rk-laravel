<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Modal;
use Rockapps\RkLaravel\Traits\WhenTrait;

class PageBase
{
    use WhenTrait;

    public const MAIN_COMP_INDEX = 'IndexRequest';
    public const MAIN_COMP_FORM = 'StoreRequest';
    public const MAIN_COMP_FORM_SINGLE = 'StoreSingleRequest';
    public const MAIN_COMP_TAB = 'TabRequest';
    public const MAIN_COMP_LIST_FORM = 'ListFormRequest';
    public const MAIN_COMP_CUSTOM = 'CustomRequest';
    public const MAIN_COMP_DASHBOARD = 'DashboardRequest';
    public const MAIN_COMP_CALENDAR = 'CalendarRequest';

    public string $main_component;

    /**
     * @param string|null $key
     * @return array|string|int|null
     */
    public static function getParams(?string $key = null)
    {
        $data = json_decode(\request()->query('params', null), 1);
        if ($key) {
            return $data[$key] ?? null;
        }
        return $data;
    }
//
//    protected function adjustValidationToReact(): array
//    {
//        $result = [];
//
//        if (!isset($this->components)) {
//            $this->components = collect([]);
//        }
//
//        foreach ($this->components as $component) {
//            $field = $component->field;
//
//            $result[$field] = $component->exportToReact($this);
//        }
//
//        return $result;
//    }

    public function exportToReact(): array
    {
        $this->validation();

        return [
            'pageHeader' => isset($this->pageHeader) ? $this->pageHeader->exportToReact() : [],
            'form' => method_exists($this, 'getFormValues') ? $this->getFormValues() : null,
            'redux' => isset($this->reduxProps) ? $this->reduxProps->toArray() : [],
            'mainComponent' => $this->main_component,
            'page' => isset($this->pageProps) ? $this->pageProps->toArray() : [],
            'broadcast' => isset($this->broadcastProps) ? $this->broadcastProps->toArray() : [],
            'components' => $this->exportComponentsToReact($this->components ?? null),
            'filters' => $this->exportComponentsToReact($this->filter_components ?? null),
            'componentsExpandable' => $this->exportComponentsToReact($this->componentsExpandable ?? null),
            'componentsSummary' => $this->exportComponentsToReact($this->componentsSummary ?? null),
            'modals' => isset($this->modals) ? $this->modals->map(function (Modal $modal) {
                return $modal->exportToReact();
            }) : [],
            'table' => isset($this->table) ? $this->table->exportToReact() : [],
            'tabs' => method_exists($this, 'getTabsValues') ? $this->getTabsValues() : null,
            'morph' => $this->morphValues ?? null,
        ];
    }

    public function validation()
    {
        throw new ResourceException('Estender conforme a página instanciada');
    }

    public function exportComponentsToReact($components = null): ?array
    {
        if (!$components) {
            return [];
        }

        $result = [];

        foreach ($components as $component) {
            $field = $component->field;

            $result[$field] = $component->exportToReact($this);
        }

        return $result;
    }

}
