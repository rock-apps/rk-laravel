<?php

namespace Rockapps\RkLaravel\Metrics;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class MetricsTrend extends MetricsBase
{
    const GROUP_BY_DAYS = 'DAYS';
    const GROUP_BY_MONTHS = 'MONTHS';
    const GROUP_BY_YEARS = 'YEARS';


    public bool $show_label = true;
    public bool $show_legend = true;
    public bool $dot = true;
    public string $prefix = '';
    public string $title = '';
    public string $subtitle = '';
    public string $tooltip = '';
    public float $decimals = 0;
    private array $span = ['xs' => 24, 'sm' => 24, 'md' => 24, 'lg' => 24];
    private array $offset = ['xs' => 0, 'sm' => 0, 'md' => 0, 'lg' => 0];
    private int $position = 1;
    private Collection $extra_data;

    private array $format_type;
    private array $range;
    private string $group_by;
    private string $range_column;
    /**
     * @var Builder
     */
    private $query;

    public function __construct(Builder $query, $range, $range_column, $group_by, $extra_data = [], $format_type = [])
    {
        $this->range = $this->setRange($range);
        $this->range_column = $range_column;
        $this->query = $query;
        $this->group_by = $group_by;
        $this->extra_data = collect($extra_data);
        $this->format_type = $format_type;
    }

    public function restrictDates($date_start, $date_end, $compare_date_start = null, $compare_date_end = null)
    {
        $this->range['actual_date_start'] = $date_start;
        $this->range['actual_date_end'] = $date_end;
        if ($compare_date_start) {
            $this->range['compare_date_start'] = $compare_date_start;
        }
        if ($compare_date_end) {
            $this->range['compare_date_end'] = $compare_date_end;
        }

        return $this;
    }

    public function count()
    {
        $actual = $this->calculate('count', '*', $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('count', '*', $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'count');
    }

    private function calculate($function, $column, $range_start, $range_end)
    {
        $format = '';
        $group_by = '';
        switch ($this->group_by) {
            case self::GROUP_BY_DAYS:
                $format = 'Y-m-d';
                $group_by = '1 day';
                break;
            case self::GROUP_BY_MONTHS:
                $format = 'Y-m';
                $group_by = '1 month';
                break;
            case self::GROUP_BY_YEARS:
                $format = 'Y';
                $group_by = '1 year';
                break;
        }

        $period = \Carbon\CarbonPeriod::create($range_start, $group_by, $range_end);
        $values = [];
        foreach ($period as $dt) {
            $v = (clone $this->query)
                ->when($this->group_by === self::GROUP_BY_DAYS, function (Builder $query) use ($dt) {
                    $query->whereDate($this->range_column, '=', $dt->format("Y-m-d"));
                })
                ->when($this->group_by === self::GROUP_BY_MONTHS, function (Builder $query) use ($dt) {
                    $query->whereMonth($this->range_column, '=', $dt->format("m"))
                        ->whereYear($this->range_column, '=', $dt->format("Y"));
                })
                ->when($this->group_by === self::GROUP_BY_YEARS, function (Builder $query) use ($dt) {
                    $query->whereYear($this->range_column, '=', $dt->format("Y"));
                })
                ->$function(
                    $column
                );
            $values[] = [
                'date' => $dt->format($format),
                'value' => $v ? $v : null
            ];
        }
        return ($values);
    }

    private function transformResult($actual, $compare, $action)
    {
        if (!$this->extra_data->offsetExists('tooltip')) {
            $this->extra_data->offsetSet('tooltip', $this->tooltip);
        }
        if (!$this->extra_data->offsetExists('prefix')) {
            $this->extra_data->offsetSet('prefix', $this->prefix);
        }
        if (!$this->extra_data->offsetExists('title')) {
            $this->extra_data->offsetSet('title', $this->title);
        }
        if (!$this->extra_data->offsetExists('subtitle')) {
            $this->extra_data->offsetSet('subtitle', $this->subtitle);
        }
        if (!$this->extra_data->offsetExists('decimals')) {
            $this->extra_data->offsetSet('decimals', $this->decimals);
        }
        if (!$this->extra_data->offsetExists('span')) {
            $this->extra_data->offsetSet('span', $this->span);
        }
        if (!$this->extra_data->offsetExists('position')) {
            $this->extra_data->offsetSet('position', $this->position);
        }
        if (!$this->extra_data->offsetExists('offset')) {
            $this->extra_data->offsetSet('offset', $this->offset);
        }
        if (!$this->extra_data->offsetExists('show_label')) {
            $this->extra_data->offsetSet('show_label', $this->show_label);
        }
        if (!$this->extra_data->offsetExists('show_legend')) {
            $this->extra_data->offsetSet('show_legend', $this->show_legend);
        }
        if (!$this->extra_data->offsetExists('dot')) {
            $this->extra_data->offsetSet('dot', $this->dot);
        }

        return [
            'type' => 'trend',
            'range' => $this->range,
            'actual' => $actual,
            'compare' => $compare,
            'group_by' => $this->group_by,
            'action' => $action,
            'extra_data' => $this->extra_data->toArray(),
            'format_type' => [
                'type' => $this->format_type['type'] ?? 'number',
                'decimals' => $this->format_type['decimals'] ?? 2,
                'prefix' => $this->format_type['prefix'] ?? '',
                'suffix' => $this->format_type['suffix'] ?? '',
            ]
        ];
    }

    public function sum($column)
    {
        $actual = $this->calculate('sum', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate(
            'sum',
            $column,
            $this->range['compare_date_start'],
            $this->range['compare_date_end']
        );
        return $this->transformResult($actual, $compare, 'sum');
    }

    public function average($column)
    {
        $actual = $this->calculate(
            'average',
            $column,
            $this->range['actual_date_start'],
            $this->range['actual_date_end']
        );
        $compare = $this->calculate(
            'average',
            $column,
            $this->range['compare_date_start'],
            $this->range['compare_date_end']
        );
        return $this->transformResult($actual, $compare, 'average');
    }

    public function max($column)
    {
        $actual = $this->calculate('max', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate(
            'max',
            $column,
            $this->range['compare_date_start'],
            $this->range['compare_date_end']
        );
        return $this->transformResult($actual, $compare, 'max');
    }

    public function min($column)
    {
        $actual = $this->calculate('min', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate(
            'min',
            $column,
            $this->range['compare_date_start'],
            $this->range['compare_date_end']
        );
        return $this->transformResult($actual, $compare, 'min');
    }
}
