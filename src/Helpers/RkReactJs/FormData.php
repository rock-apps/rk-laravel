<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;

class FormData
{
    public Collection $items;
    public array $rules;
    public array $autofill = [];
    public array $children = [];
    public array $fields;
    /** @var array|WebComponent[] $pageButtons */
    public array $pageButtons;
    /** @var Collection|FormComponent[] $components */
    public Collection $components;
    /** @var \Callable $renderLabel */
    public $renderLabel;

    public string $pageTitle = '';
    public string $pageSubtitle = '';
    /** @var array|WebComponent[] $pageChildren */
    public array $pageChildren = [];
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


    public function setPageValues($title, $subtitle = null, $showBackButton = true, $children = null, $pageStyle = null)
    {
        $this->pageTitle = $title;
        $this->pageSubtitle = $subtitle;
        $this->pageShowBackButton = $showBackButton;
        $this->pageChildren = $children;
        $this->pageStyle = $pageStyle;
        return $this;
    }

    public function getRulesValues()
    {
        return $this->rules;
    }

    public function setFormValues($action_url, array $autofill): self
    {
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
        return $this;
    }

    public function setFormCardValues($action_url, array $autofill): self
    {
        $this->formActionUrl = $action_url;
        $this->autofill = $autofill;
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
            'title' => $this->pageTitle ?: 'Título da Página',
            'subtitle' => $this->pageSubtitle ?: 'Subtítulo da Página',
            'buttons' => $buttons,
            'onBack' => $this->pageShowBackButton === true,
            'style' => $this->pageStyle,
            'children' => $children,
        ];
    }

    public function getFormValues()
    {
        return [
            'action_url' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'card' => [
                'show' => $this->cardShow,
                'title' => $this->cardTitle,
                'subtitle' => $this->cardSubtitle,
            ]
        ];
    }

}
