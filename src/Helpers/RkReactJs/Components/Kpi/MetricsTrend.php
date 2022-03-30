<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;

class MetricsTrend extends KpiComponentBase implements ComponentInterface
{

    public static function create($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field = null): self
    {
        return (new self($field))
            ->setType('kpi_metrics_value');
    }


}
