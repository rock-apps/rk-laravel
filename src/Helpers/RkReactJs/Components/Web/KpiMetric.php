<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use Rockapps\RkLaravel\Services\FakerService;
use function collect;

class KpiMetric extends WebComponentBase implements ComponentInterface
{
    public static function createKpiMetricsTrend($field): self
    {
        return (new self($field))->setType('kpi_metrics_trend');
    }

    public static function createKpiMetricsValue($field): self
    {
        return (new self($field))->setType('kpi_metrics_value');
    }

}
