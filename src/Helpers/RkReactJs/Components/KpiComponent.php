<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Services\FakerService;

class KpiComponent extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;
    use ComponentFieldAutoTrait;

    public Collection $props;
    public string $type;
    public string $field;

    public static function createKpiMetricsTrend($field): self
    {
        return (new self($field))->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field): self
    {
        return (new self($field))->setType('kpi_metrics_value');
    }

    public static function createKpiTable($field, Table $columns): self
    {
        return (new self($field))->setType('kpi_table')
            ->setKeyValue('columns',$columns->toArray());
    }

}
