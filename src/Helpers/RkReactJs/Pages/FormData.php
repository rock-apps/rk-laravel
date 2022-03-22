<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Pages;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\WebComponent;
use Rockapps\RkLaravel\Helpers\RkReactJs\TableColumns;

class FormData
{
    use PageHeaderTrait;

    public const MCOMP_INDEX = 'IndexRequest';
    public const MCOMP_STORE = 'StoreRequest';
    public const MCOMP_TAB = 'TabRequest';
    public const MCOMP_LIST_FORM = 'ListFormRequest';

    public string $main_component;
    public string $formModel = '';
    public array $rules;
    public array $autofill = [];
    public array $fields;
    /** @var Collection|FormComponent[] $components */
    public Collection $components;
    /** @var \Callable $renderLabel */
    public $renderLabel;

    public array $fixParams = [];
    public array $tabPanes = [];
    public TableColumns $tableColumns;

    public bool $formCardShow = true;
    public string $formCardTitle = '';
    public string $formCardSubtitle = '';
    public string $tabOrientation = 'vertical';

    public bool $tabCardShow = true;
    public string $tabCardTitle = '';
    public string $tabCardSubtitle = '';

    public string $formActionUrl = '';
    public array $morphValues = [];

    public function __construct(array $rules, string $main_component)
    {
        $this->main_component = $main_component;
        $this->rules = $rules;
        $this->fields = array_keys($rules);
        $this->components = collect([]);
        $this->pageButtons = [];
        $this->renderLabel = null;
        $this->autofill = [];
    }

    public function addComponent(ComponentBase $component)
    {
        $this->components->add($component);
        return $this;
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

    public function getRulesValues()
    {
        return $this->rules;
    }

    public function setForm($action_url, array $autofill = [], string $model = ''): self
    {
        $this->formModel = Str::slug($model, '_');
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
        return $this;
    }

    /**
     *
     *
     * ['field' => 'relate_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'relate_id', 'value' => 'id'],
     * ['field' => 'related_type', 'value' => '_class'], // Vai rodar um fixParams dos dados do transformer antes de enviar para a API
     * ['field' => 'related_id', 'value' => 'id'],
     *
     *
     * @param array $morph
     * @return $this
     */
    public function setMorph(array $morph)
    {
        $this->morphValues = $morph;
        return $this;
    }

    public function setFixParams($value = []): self
    {
        $this->fixParams = $value;
        return $this;
    }

    public function setFormCard($cardShow = true, $cardTitle = '', $cardSubtitle = ''): self
    {
        $this->formCardShow = $cardShow;
        $this->formCardTitle = $cardTitle;
        $this->formCardSubtitle = $cardSubtitle;
        return $this;
    }
    public function setTabCard($cardShow = true, $cardTitle = '', $cardSubtitle = ''): self
    {
        $this->tabCardShow = $cardShow;
        $this->tabCardTitle = $cardTitle;
        $this->tabCardSubtitle = $cardSubtitle;
        return $this;
    }

    public function setTab(array $tabs = [], $orientation = 'vertical'): self
    {
        $this->tabOrientation = $orientation;
        foreach ($tabs as $tab) {
            $this->addTab($tab);
        }
        return $this;
    }

    public function addTab(WebComponent $tab): self
    {
        $this->tabPanes[] = $tab;
        return $this;
    }

    public function addTableColumns(TableColumns $table_columns): self
    {
        $this->tableColumns = $table_columns;
        return $this;
    }

    public function getRulesFieldValue($field): ?array
    {
        if (!array_key_exists($field, $this->rules)) return [];

        if (is_string($this->rules[$field])) return explode('|', $this->rules[$field]);
        return $this->rules[$field];
    }

    public function exportToReact()
    {
        if ($this->main_component === self::MCOMP_LIST_FORM && !$this->tableColumns)
            throw new ResourceException('tableColumns não definido');

        if ($this->main_component === self::MCOMP_LIST_FORM && !$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if ($this->main_component === self::MCOMP_STORE && !$this->formActionUrl)
            throw new ResourceException('formActionUrl não definido');

        if ($this->main_component === self::MCOMP_INDEX && !isset($this->tableColumns))
            throw new ResourceException('tableColumns não definido');

        $result = $this->adjustValidationToReact();

        // OS componentes do react retornam intencionalmente como camelCase
        return [
            'pageHeader' => method_exists($this, 'getPageHeaderValues') ? $this->getPageHeaderValues() : null,
            'form' => method_exists($this, 'getFormValues') ? $this->getFormValues() : null,
            'mainComponent' => $this->main_component,
            'components' => $result,
            'tableColumns' => isset($this->tableColumns) ? $this->tableColumns->toArray() : [],
            'tabs' => method_exists($this, 'getTabsValues') ? $this->getTabsValues() : null,
            'morph' => $this->morphValues,
        ];
    }

    private function adjustValidationToReact()
    {
        $result = [];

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

    public function getFormValues()
    {
        return [
            'model' => $this->formModel,
            'actionUrl' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'fixParams' => $this->fixParams,
            'card' => [
                'show' => $this->formCardShow,
                'title' => $this->formCardTitle,
                'subtitle' => $this->formCardSubtitle,
            ]
        ];
    }

    public function getTabsValues()
    {
        $tabs = [];
        foreach ($this->tabPanes as $tab) {
            $tabs[] = $tab->exportToReact();
        }


        return [
            'orientation' => $this->tabOrientation,
            'default' => $this->tabOrientation,
            'tabPanes' => $tabs,
            'card' => [
                'show' => $this->tabCardShow,
                'title' => $this->tabCardTitle,
                'subtitle' => $this->tabCardSubtitle,
            ]
        ];
    }

}
