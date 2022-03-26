<?php

namespace Rockapps\RkLaravel\Metrics;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;

class MetricsTable
{

    public string $title = '';
    public string $subtitle = '';
    public string $tooltip = '';
    private array $span = ['xs' => 24, 'sm' => 24, 'md' => 24, 'lg' => 24];
    private array $offset = ['xs' => 0, 'sm' => 0, 'md' => 0, 'lg' => 0];
    private int $position = 1;
    private Collection $extra_data;
    private Table $table_component;
    private Collection $data;

    public function __construct(Table $table_component, $data, $extra_data = [])
    {
        $this->table_component = $table_component;
        $this->data = collect($data);
        $this->extra_data = collect($extra_data);
    }

    public function build()
    {
        if (!$this->extra_data->offsetExists('tooltip')) $this->extra_data->offsetSet('tooltip', $this->tooltip);
        if (!$this->extra_data->offsetExists('title')) $this->extra_data->offsetSet('title', $this->title);
        if (!$this->extra_data->offsetExists('subtitle')) $this->extra_data->offsetSet('subtitle', $this->subtitle);
        if (!$this->extra_data->offsetExists('span')) $this->extra_data->offsetSet('span', $this->span);
        if (!$this->extra_data->offsetExists('position')) $this->extra_data->offsetSet('position', $this->position);
        if (!$this->extra_data->offsetExists('offset')) $this->extra_data->offsetSet('offset', $this->offset);

        return [
            'table' => $this->table_component->exportToReact(),
            'data' => $this->data->toArray(),
            'extra_data' => $this->extra_data->toArray(),
        ];
    }
}
