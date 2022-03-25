<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Services\FakerService;

class WebComponent extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;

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
        'tabpane',
        'typography_text',
        'typography_paragraph',
        'typography_title',
        'kpi_metrics_trend',
        'kpi_metrics_value',
        'kpi_table',
    ];

    public Collection $props;
    public string $type;
    public string $field;

    public function __construct($field = null)
    {
        $this->setField($field);

        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

    public function setField($field = '')
    {
        $this->field = $field ?: FakerService::randomString(10);
        return $this;
    }

    public static function createDivider($text = null, $orientation = 'left', $plain = true, $dashed = false, $className = null, $orientationMargin = null, $field = ''): self
    {
        return (new self($field))->setType('divider')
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

    public function setType($type)
    {
        if (!in_array($type, self::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }
        $this->type = $type;
        return $this;
    }

    public static function createTypographyText($content, $field = null): self
    {
        return (new self($field))->setType('typography_text')
            ->setField($field)
            ->setPropsToComponent([
                'content' => $content,
            ])
            ->setKeyValue(self::cols, [])
            ->setKeyValue('order', 1);
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public static function createTypographyParagraph($content, $field = null): self
    {
        return (new self($field))->setType('typography_paragraph')
            ->setField($field)
            ->setPropsToComponent([
                'content' => $content,
            ])
            ->setColsFullWidth();
    }

    public static function createTypographyTitle($content, $level = 2, $field = null): self
    {
        return (new self($field))->setType('typography_title')
            ->setField($field)
            ->setPropsToComponent([
                'content' => $content,
                'level' => $level,
            ])
            ->setColsFullWidth();
    }

    public static function createKpiMetricsTrend($field): self
    {
        return (new self($field))->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field): self
    {
        return (new self($field))->setType('kpi_metrics_value');
    }

    public static function createKpiTable($field): self
    {
        return (new self($field))->setType('kpi_table');
    }

    public static function createButton($label, $link, $type = 'primary', $icon = null, $block = true): self
    {
        return (new self())->setType('button')
            ->setPropsToComponent([
                'label' => $label,
                'type' => $type,
                'link' => $link,
                'icon' => $icon,
                'block' => $block
            ]);
    }

    public static function createTabs(array $tabs, array $props = []): self
    {
        return (new self())->setType('tabs')
            ->setPropsToComponent(array_merge($props, ['tabs' => $tabs]));
    }

    public static function createTabPane(string $title, string $request, $subtitle = '', $icon = ''): self
    {
        return (new self())->setType('tabpane')
            ->setPropsToComponent([
                'id' => FakerService::randomString(),
                'title' => $title,
                'subtitle' => $subtitle,
                'icon' => $icon,
                'request' => $request
            ]);
    }

    public function exportToReact(): array
    {
        return [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $this->type,
                'showIf' => $this->props->get(self::rkReactJsShowIf),
                'hiddenIf' => $this->props->get(self::rkReactJsHideIf),
            ],
            'col' => $this->props->get('cols'),
            'props' => $this->props->get('propsToComponent'),
        ];
    }
}
