<?php

namespace Rockapps\RkLaravel\Metrics;

use Closure;
use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Constants\Colors;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class MetricsPie extends MetricsBase
{
    public bool $show_legend = true;
    public string $prefix = '';
    public string $title = '';
    public string $subtitle = '';
    public string $tooltip = '';
    public float $decimals = 0;
    public float $total_value = 0;
    private array $span = ['xs' => 24, 'sm' => 24, 'md' => 24, 'lg' => 24];
    private array $offset = ['xs' => 0, 'sm' => 0, 'md' => 0, 'lg' => 0];
    private int $position = 1;
    private Collection $extra_data;
    private Collection $series;

    public function __construct($extra_data = [])
    {
        $this->extra_data = collect($extra_data);
        $this->decimals = $this->extra_data->get('decimals', 0);
        $this->prefix = $this->extra_data->get('prefix', '');
        $this->series = collect([]);
    }

    public function addSerie($title, $value, $color = null, $key = null, array $opts = []): MetricsPie
    {
        if (!$key) {
            $key = $this->series->count() + 1;
        }

        if (!$color) {
            $color = Colors::getRandom();
        }

        $this->total_value += $value;
        $this->series->add([
            'title' => $title,
            'key' => 'serie_' . $key,
            'color' => $color,
            'value' => $value,
            'show_label' => $opts['show_label'] ?? true,
            'dot' => $opts['dot'] ?? true,
            'format_type' => [
                'type' => $opts['type'] ?? 'number',
                'decimals' => $opts['decimals'] ?? $this->decimals,
                'prefix' => $opts['prefix'] ?? $this->prefix,
                'suffix' => $opts['suffix'] ?? '',
            ]
        ]);
        return $this;
    }


    /**
     *
     * ->addSerieByQuery(
     *      GoalResult::selectRaw('status as title, count(*) as value')
     *          ->groupBy('status')
     *          ->get(),
     *      function ($label) {return 'mod' . $label;},
     *      function ($label) {return null;}
     * );
     *
     * @param Collection $collection
     * @param Closure|null $fn_title
     * @param Closure|null $fn_color
     * @param array $opts
     * @return $this
     */
    public function addSerieByQuery(
        Collection $collection,
        Closure $fn_title = null,
        Closure $fn_color = null,
        array $opts = []
    ): self {
        foreach ($collection as $item) {
            if (!isset($item['title'], $item['value'])) {
                throw new ResourceException('A Query não está no padrão correto. Verifique a documentação do método');
            }

            $title = $fn_title ? $fn_title->__invoke($item['title']) : $item['title'];
            $color = $fn_color ? $fn_color->__invoke($item['title']) : null;
            $this->addSerie($title, $item['value'], $color, null, $opts);
        }

        return $this;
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
            $number = number_format($this->total_value, $this->decimals, ',', '.');
            $this->subtitle = 'Total ' . $this->prefix . $number;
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
            'type' => 'pie',
            'extra_data' => $this->extra_data->toArray(),
            'series' => $this->series->toArray(),
        ];

        foreach ($this->series as $serie) {
            $return[$serie['key']] = $serie['value'];
        }

        return $return;
    }

}
