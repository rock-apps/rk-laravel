<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class MetricsSeries extends KpiComponentBase implements ComponentInterface
{

    public static function create($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_series');
    }

}
