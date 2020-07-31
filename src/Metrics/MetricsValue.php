<?php

namespace Rockapps\RkLaravel\Metrics;

use Illuminate\Database\Eloquent\Builder;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class MetricsValue extends MetricsBase
{
    const RANGE_7 = '7';
    const RANGE_15 = '15';
    const RANGE_30 = '30';
    const RANGE_60 = '60';
    const RANGE_365 = '365';
    const RANGE_TODAY = 'TODAY';
    const RANGE_MTD = 'MTD';
    const RANGE_YTD = 'YTD';
    private $range;
    private $range_column;
    /**
     * @var Builder
     */
    private $query_actual;
    /**
     * @var Builder
     */
    private $query_compare;
    /**
     * @var array
     */
    private $extra_data;

    public function __construct(Builder $query, $range, $range_column, $extra_data = [])
    {
        if (!in_array($range, [
            self::RANGE_7, self::RANGE_15, self::RANGE_30, self::RANGE_60, self::RANGE_365, self::RANGE_TODAY, self::RANGE_MTD, self::RANGE_YTD,
        ])) {
            throw new ResourceException("Intervalo inválido ($range).");
        }
        $this->range = $this->setRange($range);
        $this->range_column = $range_column;
        $this->query_actual = clone $query;
        $this->query_compare = clone $query;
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
        $actual = $this->query_actual
            ->whereDate($this->range_column, '>=', $this->range['actual_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['actual_date_end'])
            ->count();
        $compare = $this->query_compare
            ->whereDate($this->range_column, '>=', $this->range['compare_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['compare_date_end'])
            ->count();
        return $this->transformResult($actual, $compare);
    }

    private function transformResult($actual, $compare)
    {
        return [
            'range' => $this->range,
            'actual' => (float)$actual,
            'compare' => (float)$compare,
            'ratio' => (float)(!$compare ? 0 : round($actual / $compare, 2)),
            'extra_data' => $this->extra_data,
        ];
    }

    public function sum($column)
    {
        $actual = $this->query_actual
            ->whereDate($this->range_column, '>=', $this->range['actual_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['actual_date_end'])
            ->sum($column);
        $compare = $this->query_compare
            ->whereDate($this->range_column, '>=', $this->range['compare_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['compare_date_end'])
            ->sum($column);
        return $this->transformResult($actual, $compare);
    }

    public function average($column)
    {
        $actual = $this->query_actual
            ->whereDate($this->range_column, '>=', $this->range['actual_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['actual_date_end'])
            ->average($column);
        $compare = $this->query_compare
            ->whereDate($this->range_column, '>=', $this->range['compare_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['compare_date_end'])
            ->average($column);
        return $this->transformResult($actual, $compare);
    }

    public function max($column)
    {
        $actual = $this->query_actual
            ->whereDate($this->range_column, '>=', $this->range['actual_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['actual_date_end'])
            ->max($column);
        $compare = $this->query_compare
            ->whereDate($this->range_column, '>=', $this->range['compare_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['compare_date_end'])
            ->max($column);
        return $this->transformResult($actual, $compare);
    }

    public function min($column)
    {
        $actual = $this->query_actual
            ->whereDate($this->range_column, '>=', $this->range['actual_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['actual_date_end'])
            ->min($column);
        $compare = $this->query_compare
            ->whereDate($this->range_column, '>=', $this->range['compare_date_start'])
            ->whereDate($this->range_column, '<=', $this->range['compare_date_end'])
            ->min($column);
        return $this->transformResult($actual, $compare);
    }
}
