<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class KpiMetric extends WebComponentBase implements ComponentInterface
{
    public static function createKpiMetricsTrend($field): self
    {
        return (new self($field))->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsSeries($field): self
    {
        return (new self($field))->setType('kpi_metrics_series');
    }

    public static function createKpiMetricsValue($field): self
    {
        return (new self($field))->setType('kpi_metrics_value');
    }

}
