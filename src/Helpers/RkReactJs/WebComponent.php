<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs;

use Illuminate\Support\Collection;

class WebComponent extends ComponentBase
{
    use ComponentColsTrait;

    const KEYS = [
        self::cols,
        self::propsToComponent,
    ];
    const cols = 'cols';
    const propsToComponent = 'propsToComponent';

    const FORM_TYPES = [
        'button',
        'description',
        'statistic',
        'typography',
    ];

    public Collection $props;
    public string $field;
    public string $type;

    public function __construct($field)
    {
        $this->field = $field;
        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

    public static function createDivider($field, $text = null, $orientation = 'center', $plain = true, $dashed = false, $className = null, $orientationMargin = null): self
    {
        return (new self($field))->setType('divider')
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

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    public function setPropsToComponent(array $value = []): self
    {
        $value = array_merge($this->props->get(self::propsToComponent, []), $value);
        return $this->setKeyValue(self::propsToComponent, $value);
    }

    public function exportToReact(): array
    {
        return [
            'rk_react_js' => [
                'type' => $this->type,
            ],
            'col' => $this->props->get('cols'),
            'props' => $this->props->get('propsToComponent'),
        ];
    }
}
