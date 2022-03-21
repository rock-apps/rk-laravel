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
    /** @var array|FormComponent[] $buttons */
    public array $buttons;
    /** @var Collection|FormComponent[] $components */
    public Collection $components;
    /** @var \Callable $renderLabel */
    public $renderLabel;
    public string $pageTitle = '';
    public string $pageSubtitle = '';
    /** @var array|FormComponent[] $pageChildren */
    public array $pageChildren = [];
    public array $pageStyle = [
        'borderBottom' => '1px solid #cccccc'
    ];
    public string $formActionUrl = '';
    public bool $showBackButton = true;

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->fields = array_keys($rules);
        $this->items = collect([]);
        $this->components = collect([]);
        $this->buttons = [];
        $this->renderLabel = null;
        $this->autofill = [];
    }

    public function addComponent(FormComponent $component)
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
        $this->title = $title;
        $this->subtitle = $subtitle;
        $this->showBackButton = $showBackButton;
        $this->pageChildren = $children;
//        $this->pageStyle = $children;
        return $this;
    }

    public function getRulesValues()
    {
        return $this->rules;
    }

    public function setFormValues($action_url, array $autofill): self
    {
        $this->action_url = $action_url;
        $this->autofill = $autofill;
        return $this;
    }

    public function addButton(FormComponent $button): self
    {
        $this->buttons[] = $button;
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
        foreach ($this->buttons as $button) {
            $buttons[] = [
                'label' => $button->props['labels'],
                'icon' => $button->props[FormComponent::propsToComponent]['icon'],
                'url' => $button->props[FormComponent::propsToComponent]['url'],
                'type' => $button->props[FormComponent::propsToComponent]['type'],
            ];
        }
        $children = [];
//        foreach ($this->pageChildren as $button) {
//            $buttons[] = [
//                'label' => $button->props['labels'],
//                'icon' => $button->props[FormComponent::propsToComponent]['icon'],
//                'url' => $button->props[FormComponent::propsToComponent]['url'],
//                'type' => $button->props[FormComponent::propsToComponent]['type'],
//            ];
//        }

        return [
            'title' => $this->pageTitle ?: 'Título da Página',
            'subtitle' => $this->pageSubtitle ?: 'Subtítulo da Página',
            'buttons' => $buttons,
            'onBack' => $this->showBackButton === true,
            'style' => $this->pageStyle,
            'children' => $this->children,
        ];
    }

    public function getFormValues()
    {
        return [
            'action_url' => $this->formActionUrl,
            'autofill' => $this->autofill,
            'card' => [
                'show' => (bool)rand(0, 1),
                'title' => 'titulo do card',
                'subtitle' => 'subtitulo do card',
            ]
        ];
    }

}
