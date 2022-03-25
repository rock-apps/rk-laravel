<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\TableColumns;
use Rockapps\RkLaravel\Services\FakerService;

class KpiComponent extends ComponentBase implements ComponentInterface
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

    public function setType($type)
    {
        if (!in_array($type, self::TYPES)) {
            throw new ResourceException("Tipo de componente inválido: $type");
        }
        $this->type = $type;
        return $this;
    }

    public function setKeyValue($key, $value): self
    {
        $this->props[$key] = $value;
        return $this;
    }

    public static function createKpiMetricsTrend($field): self
    {
        return (new self($field))->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field): self
    {
        return (new self($field))->setType('kpi_metrics_value');
    }

    public static function createKpiTable($field, TableColumns $columns): self
    {
        return (new self($field))->setType('kpi_table')
            ->setKeyValue('columns',$columns->toArray());
    }

    public function exportToReact(): array
    {
        return [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $this->type,
            ],
            'table' => $this->props->get('columns'),
            'col' => $this->props->get('cols'),
            'props' => $this->props->get('propsToComponent'),
        ];
    }
}
