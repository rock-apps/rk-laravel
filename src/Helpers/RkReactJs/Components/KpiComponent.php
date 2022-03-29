<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;

class KpiComponent extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;
    use ComponentFieldAutoTrait;

    const TYPES = [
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
        $this->setColsSmall();
    }

    public static function createKpiMetricsTrend($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_value');
    }

    public static function createKpiTable(Table $table, $field = null): self
    {
        return (new self($field))
            ->setType('kpi_table')
            ->setKeyValue('table', $table);
    }

}
