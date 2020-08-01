<?php

namespace Rockapps\RkLaravel\Metrics;

use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class MetricsValue extends MetricsBase
{
    private $range;
    private $range_column;
    /**
     * @var Builder
     */
    private $query;
    /**
     * @var array
     */
    private $extra_data;

    public function __construct(Builder $query, $range, $range_column, $extra_data = [])
    {
        $this->range = $this->setRange($range);
        $this->range_column = $range_column;
        $this->query = $query;
        $this->extra_data = $extra_data;
    }

    public function setRange($range)
    {
        switch ($range) {

            case self::RANGE_7:

                return [
                    'key' => self::RANGE_7,
                    'actual_date_start' => now()->subDays(7)->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subDays(15)->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subDays(8)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_15:
                return [
                    'key' => self::RANGE_15,
                    'actual_date_start' => now()->subDays(15)->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subDays(31)->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subDays(16)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_30:
                return [
                    'key' => self::RANGE_30,
                    'actual_date_start' => now()->subDays(30)->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subDays(61)->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subDays(31)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_60:
                return [
                    'key' => self::RANGE_60,
                    'actual_date_start' => now()->subDays(60)->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subDays(121)->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subDays(61)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_TODAY:
                return [
                    'key' => self::RANGE_TODAY,
                    'actual_date_start' => now()->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subDays(1)->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subDays(1)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_MTD:
                return [
                    'key' => self::RANGE_MTD,
                    'actual_date_start' => now()->firstOfMonth()->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subMonths(1)->firstOfMonth()->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subMonths(1)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            case self::RANGE_YTD:
                return [
                    'key' => self::RANGE_YTD,
                    'actual_date_start' => now()->firstOfYear()->format('Y-m-d') . ' 00:00:00',
                    'actual_date_end' => now()->format('Y-m-d') . ' 23:59:59',
                    'compare_date_start' => now()->subYears(1)->firstOfYear()->format('Y-m-d') . ' 00:00:00',
                    'compare_date_end' => now()->subYears(1)->format('Y-m-d') . ' 23:59:59',
                ];
                break;
            default:
                break;
        }
        throw new ResourceException('Range Inválido');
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
            ->$function($column);
    }

    private function transformResult($actual, $compare, $action)
    {
        return [
            'type' => 'value',
            'range' => $this->range,
            'actual' => (float)$actual,
            'compare' => (float)$compare,
            'ratio' => (float)(!$compare ? 0 : round($actual / $compare, 2)),
            'extra_data' => $this->extra_data,
            'action' => $action,
        ];
    }

    public function sum($column)
    {
        $actual = $this->calculate('sum', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('sum', $column, $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'sum');
    }

    public function average($column)
    {
        $actual = $this->calculate('average', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('average', $column, $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'average');
    }

    public function max($column)
    {
        $actual = $this->calculate('max', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('max', $column, $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'max');
    }

    public function min($column)
    {
        $actual = $this->calculate('min', $column, $this->range['actual_date_start'], $this->range['actual_date_end']);
        $compare = $this->calculate('min', $column, $this->range['compare_date_start'], $this->range['compare_date_end']);
        return $this->transformResult($actual, $compare, 'min');
    }
}
