<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi;

class MetricsPie extends KpiComponentBase
{

    public static function create($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_pie_chart');
    }

}
