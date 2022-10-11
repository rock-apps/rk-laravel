<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi;

class MetricsFunnel extends KpiComponentBase
{

    public static function create($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_funnel_chart');
    }

}
