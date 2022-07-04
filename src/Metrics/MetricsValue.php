<?php

namespace Rockapps\RkLaravel\Metrics;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class MetricsValue extends MetricsBase
{
    public string $prefix = '';
    public string $title = '';
    public string $subtitle = '';
    public string $tooltip = '';
    public float $decimals = 0;
    public float $decimals_ratio = 1;
    private array $range;
    private array $span = ['xs' => 24, 'sm' => 12, 'md' => 6, 'lg' => 6];
    private array $offset = ['xs' => 0, 'sm' => 0, 'md' => 0, 'lg' => 0];
    private int $position = 1;
    private string $range_column;
    private Collection $extra_data;
    /**
     * @var Builder
     */
    private $query;

    /**
     *
     * Passar as propriedades no extra data
     *
     *
     * @param Builder $query
     * @param $range
     * @param $range_column
     * @param array $extra_data
     */
    public function __construct(Builder $query, $range, $range_column, $extra_data = [])
    {
        $this->range = $this->setRange($range);
        $this->range_column = $range_column;
        $this->query = $query;
        $this->extra_data = collect($extra_data);
    }

    public function count()
    {
        $actual = $this->calculate('count', '*', $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('count', '*', $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'count');
    }

    private function calculate($function, $column, $range_start, $range_end)
    {
        return (clone $this->query)
            ->whereDate($this->range_column, '>=', $range_start)
            ->whereDate($this->range_column, '<=', $range_end)
            ->$function(
                $column
            );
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
        if (!$this->extra_data->offsetExists('decimals_ratio')) {
            $this->extra_data->offsetSet('decimals_ratio', $this->decimals_ratio);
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

        return [
            'type' => 'value',
            'range' => $this->range,
            'actual' => (float)$actual,
            'compare' => (float)$compare,
            'ratio' => (float)(!$compare ? 0 : round(($actual / $compare - 1) * 100, 2)),
            'extra_data' => $this->extra_data->toArray(),
            'action' => $action,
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
