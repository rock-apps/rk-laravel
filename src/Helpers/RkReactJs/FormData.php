<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class FormData
{
    public Collection $items;
    public array $rules;
    public array $fields;
    /** @var Collection|FormComponent[] $components */
    public Collection $components;
    /** @var \Callable $renderLabel */
    public  $renderLabel;
    public string $title = '';
    public string $subtitle = '';
    public string $action_url = '';

    public function __construct(array $rules)
    {
        $this->rules = $rules;
        $this->fields = array_keys($rules);
        $this->items = collect([]);
        $this->components = collect([]);
        $this->renderLabel = null;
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


    public function setPageValues($title, $subtitle = null)
    {
        $this->title = $title;
        $this->subtitle = $subtitle;
        return $this;
    }

    public function getRulesValues()
    {
        return $this->rules;
    }

    public function getRulesFieldValue($field): ?array
    {
        if (!array_key_exists($field, $this->rules)) return [];

        if (is_string($this->rules[$field])) return explode('|', $this->rules[$field]);
        return $this->rules[$field];
    }

    public function getPageValues()
    {
        return [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
        ];
    }

    public function getFormValues()
    {
        return [
            'action_url' => $this->action_url,
        ];
    }

}
