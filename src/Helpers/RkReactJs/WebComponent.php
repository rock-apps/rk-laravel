<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class WebComponent extends ComponentBase
{
    use ComponentColsTrait;

    const KEYS = [
        self::cols,
        self::propsToComponent,
    ];
    const cols = 'cols';
    const propsToComponent = 'propsToComponent';

    const TYPES = [
        'button',
        'divider',
        'descriptions',
        'statistics',
        'typography',
    ];

    public Collection $props;
    public string $type;
    public string $field;

    public function __construct($field = null)
    {
        $this->field = $field ?: (string)str_replace('.', '', microtime(true));
        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

    public static function createDivider($text = null, $orientation = 'center', $plain = true, $dashed = false, $className = null, $orientationMargin = null, $field = null): self
    {
        return (new self())->setType('divider')
            ->setField($field)
            ->setPropsToComponent([
                'orientation' => $orientation,
                'dashed' => $dashed,
                'plain' => $plain,
                'className' => $className,
                'children' => $text,
                'orientationMargin' => $orientationMargin,
            ])
            ->setColsFullWidth();
    }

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

    public function setField($field)
    {
        $this->field = $field;
        return $this;
    }

    public function setType($type)
    {
        if (!in_array($type, self::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }
        $this->type = $type;
        return $this;
    }

    public static function createButton($label, $link, $type = 'primary', $icon = null): self
    {
        return (new self())->setType('button')
            ->setPropsToComponent([
                'label' => $label,
                'type' => $type,
                'link' => $link,
                'icon' => $icon
            ]);
    }

    public function exportToReact(): array
    {
        return [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $this->type,
            ],
            'col' => $this->props->get('cols'),
            'props' => $this->props->get('propsToComponent'),
        ];
    }
}
