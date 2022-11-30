<?php

namespace Rockapps\RkLaravel\Metrics;

use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class MetricsSerie extends MetricsBase
{
    public const GROUP_BY_DAYS = 'DAYS';
    public const GROUP_BY_MONTHS = 'MONTHS';
    public const GROUP_BY_YEARS = 'YEARS';

    public const SERIE_TYPE_LINE = 'line';
    public const SERIE_TYPE_BAR = 'bar';
    public const SERIE_TYPE_AREA = 'area';

    public bool $show_legend = true;
    public string $prefix = '';
    public string $title = '';
    public string $subtitle = '';
    public string $tooltip = '';
    public float $decimals = 0;
    private array $span = ['xs' => 24, 'sm' => 24, 'md' => 24, 'lg' => 24];
    private array $offset = ['xs' => 0, 'sm' => 0, 'md' => 0, 'lg' => 0];
    private int $position = 1;
    private Collection $extra_data;

    private ?string $date_start = null;
    private ?string $date_end = null;
    private Collection $series;
    private string $group_by;

    public function __construct($group_by, $date_start = null, $date_end = null, $extra_data = [])
    {
        $this->group_by = $group_by;
        $this->extra_data = collect($extra_data);
        $this->series = collect([]);
        $this->date_start = $date_start;
        $this->date_end = $date_end;
    }

    public function addSerieByValues(
        $title,
        $key,
        $color,
        $values,
        $opts = [],
        $serie_type = self::SERIE_TYPE_LINE
    ): void {
        $this->addSerie($title, $key, $color, $values, $opts, $serie_type);
    }

    public function addSerie(
        $title,
        $key,
        $color,
        $values,
        array $opts = [],
        $serie_type = self::SERIE_TYPE_LINE
    ): MetricsSerie {
        if (!in_array($serie_type, [self::SERIE_TYPE_AREA, self::SERIE_TYPE_LINE, self::SERIE_TYPE_BAR], true)) {
            throw new ResourceException('Tipo de série inválida.');
        }

        $this->series->add([
            'serie_type' => $serie_type,
            'title' => $title,
            'key' => 'serie_' . $key,
            'color' => $color,
            'fill' => $opts['fill'] ?? null,
            'values' => $values,
            'show_label' => $opts['show_label'] ?? true,
            'dot' => $opts['dot'] ?? true,
            'format_type' => [
                'type' => $opts['type'] ?? 'number',
                'decimals' => $opts['decimals'] ?? 2,
                'prefix' => $opts['prefix'] ?? '',
                'suffix' => $opts['suffix'] ?? '',
            ]
        ]);
        return $this;
    }

    public function addSerieLinearProgress(
        $title,
        $key,
        $color,
        $start_at,
        $end_at,
        $value_start,
        $value_end,
        array $opts = [],
        $serie_type = self::SERIE_TYPE_LINE
    ): void {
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

        $period = CarbonPeriod::create($start_at, $group_by, $end_at);
        $values = [];

        $delta = abs($value_end - $value_start) / $period->count();
        $i = 0;
        foreach ($period as $dt) {
            $values[] = [
                'date' => $dt->format($format),
                'value' => $value_start + $i * $delta,
            ];
            $i++;
        }

        $this->addSerie($title, $key, $color, $values, $opts, $serie_type);
    }

    public function addSerieFixed(
        $title,
        $key,
        $color,
        $start_at,
        $end_at,
        $value,
        array $opts = [],
        $serie_type = self::SERIE_TYPE_LINE
    ): void {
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

        $period = CarbonPeriod::create($start_at, $group_by, $end_at);
        $values = [];

        foreach ($period as $dt) {
            $values[] = [
                'date' => $dt->format($format),
                'value' => $value,
            ];
        }

        $this->addSerie($title, $key, $color, $values, $opts, $serie_type);
    }

    public function addSerieByQuery(
        Builder $query,
        $function,
        $function_column,
        $range_column,
        $title,
        $key,
        $color,
        $range_start = null,
        $range_end = null,
        array $opts = [],
        $serie_type = self::SERIE_TYPE_LINE
    ): void {
        if (!$range_start) {
            $range_start = $this->date_start;
        }
        if (!$range_end) {
            $range_end = $this->date_end;
        }

        $values = $this->calculate($query, $function, $function_column, $range_column, $range_start, $range_end);

        $this->addSerie($title, $key, $color, $values, $opts, $serie_type);
    }

    private function calculate(
        Builder $query,
        $function,
        $function_column,
        $range_column,
        $range_start,
        $range_end
    ): array {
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

        $period = CarbonPeriod::create($range_start, $group_by, $range_end);
        $values = [];
        foreach ($period as $dt) {
            $v = (clone $query)
                ->when($this->group_by === self::GROUP_BY_DAYS, function (Builder $query) use ($dt, $range_column) {
                    $query->whereDate($range_column, '=', $dt->format("Y-m-d"));
                })
                ->when(
                    $this->group_by === self::GROUP_BY_MONTHS,
                    function (Builder $query) use ($dt, $range_column) {
                        $query->whereMonth($range_column, '=', $dt->format("m"))
                            ->whereYear($range_column, '=', $dt->format("Y"));
                    }
                )
                ->when(
                    $this->group_by === self::GROUP_BY_YEARS,
                    function (Builder $query) use ($dt, $range_column) {
                        $query->whereYear($range_column, '=', $dt->format("Y"));
                    }
                )
                ->$function(
                    $function_column
                );

            $values[] = [
                'date' => $dt->format($format),
                'value' => $v ?: null
            ];
        }
        return ($values);
    }

    public function transformResult(): array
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
        if (!$this->extra_data->offsetExists('show_legend')) {
            $this->extra_data->offsetSet('show_legend', $this->show_legend);
        }

        $return = [
            'type' => 'series',
            'group_by' => $this->group_by,
            'extra_data' => $this->extra_data->toArray(),
            'series' => $this->series->toArray(),
        ];

        foreach ($this->series as $serie) {
            $return[$serie['key']] = $serie['values'];
        }

        return $return;
    }

}
