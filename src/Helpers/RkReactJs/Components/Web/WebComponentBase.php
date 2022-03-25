<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Illuminate\Support\Collection;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentColsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentFieldAutoTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentShowHideTrait;
use function collect;

class WebComponentBase extends ComponentBase implements ComponentInterface
{
    use ComponentColsTrait;
    use ComponentShowHideTrait;
    use ComponentFieldAutoTrait;

    const KEYS = [
        self::cols,
        self::propsToComponent,
    ];
    const cols = 'cols';

    const TYPES = [
        'button',
        'divider',
        'descriptions',
        'statistics',
        'tabpane',
        'typography_text',
        'typography_paragraph',
        'typography_title',
        'kpi_metrics_trend',
        'kpi_metrics_value',
        'kpi_table',
    ];

    public Collection $props;
    public string $type;
    public string $field;

    public function __construct($field = null)
    {
        $this->setField($field);

        $this->props = collect([]);
        $this->setCols(24, 24, 8, 6, 1);
    }

    public function exportToReact(): array
    {
        return [
            'rk_react_js' => [
                'field' => $this->field,
                'type' => $this->type,
                'showIf' => $this->props->get(self::rkReactJsShowIf),
                'hiddenIf' => $this->props->get(self::rkReactJsHideIf),
            ],
            'col' => $this->props->get('cols'),
            'props' => $this->props->get('propsToComponent'),
        ];
    }
}
