<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Kpi;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;

use function collect;

class KpiComponentBase extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;
    use ComponentFieldAutoTrait;

    public const TYPES = [
        'kpi_metrics_funnel_chart',
        'kpi_metrics_pie_chart',
        'kpi_metrics_trend',
        'kpi_metrics_value',
        'kpi_metrics_series',
    ];

    public Collection $props;
    public string $type;
    public string $field;

    public function __construct($field = '')
    {
        $this->setField($field);
        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

}
