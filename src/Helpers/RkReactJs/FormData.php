<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class FormData
{
    public Collection $items;
    public string $formModel = '';
    public array $rules;
    public array $autofill = [];
    public array $fields;
    /** @var array|WebComponent[] $pageButtons */
    public array $pageButtons;
    /** @var Collection|FormComponent[] $components */
    public Collection $components;
    /** @var \Callable $renderLabel */
    public $renderLabel;

    public string $pageTitle = 'Título da Página';
    public string $pageSubtitle = '';
    /** @var array|WebComponent[] $pageChildren */
    public array $pageChildren = [];
    public array $fixParams = [];
    public array $pageStyle = [
        'borderBottom' => '1px solid #cccccc'
    ];

    public bool $cardShow = true;
    public string $cardTitle = '';
    public string $cardSubtitle = '';

    public string $formActionUrl = '';
    public bool $pageShowBackButton = true;

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->fields = array_keys($rules);
        $this->items = collect([]);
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


    public function setPageHeaderValues($title, $subtitle = '', $showBackButton = true, $children = [], $pageStyle = ['borderBottom' => '1px solid #cccccc'])
    {
        $this->pageTitle = $title;
        $this->pageSubtitle = $subtitle;
        $this->pageShowBackButton = $showBackButton;
        $this->pageChildren = $children;
        $this->pageStyle = $pageStyle;
        return $this;
    }

    public function setPageHeaderHide($value = true)
    {
        $this->pageStyle = ['display' => 'none'];
        return $this;
    }

    public function getRulesValues()
    {
        return $this->rules;
    }

    public function setFormValues($action_url, array $autofill = [], string $model = ''): self
    {
        $this->formModel = Str::slug($model, '_');
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
        return $this;
    }

    public function setFixParams($value = []): self
    {
        $this->fixParams = $value;
        return $this;
    }

    public function setFormCardValues($cardShow = true, $cardTitle = '', $cardSubtitle = ''): self
    {
        $this->cardShow = $cardShow;
        $this->cardTitle = $cardTitle;
        $this->cardSubtitle = $cardSubtitle;
        return $this;
    }

    public function addButton(WebComponent $button): self
    {
        $this->pageButtons[] = $button;
        return $this;
    }

    public function getRulesFieldValue($field): ?array
    {
        if (!array_key_exists($field, $this->rules)) return [];

        if (is_string($this->rules[$field])) return explode('|', $this->rules[$field]);
        return $this->rules[$field];
    }

    public function getPageValues()
    {
        $buttons = [];
        foreach ($this->pageButtons as $button) {
            $buttons[] = $button->exportToReact();
        }
        $children = [];
        foreach ($this->pageChildren as $child) {
            $children[] = $child->exportToReact();
        }

        return [
            'title' => $this->pageTitle,
            'subtitle' => $this->pageSubtitle,
            'buttons' => $buttons,
            'onBack' => $this->pageShowBackButton === true,
            'style' => $this->pageStyle,
            'children' => $children,
        ];
    }

    public function getFormValues()
    {
        return [
            'model' => $this->formModel,
            'actionUrl' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'fixParams' => $this->fixParams,
            'card' => [
                'show' => $this->cardShow,
                'title' => $this->cardTitle,
                'subtitle' => $this->cardSubtitle,
            ]
        ];
    }

}
