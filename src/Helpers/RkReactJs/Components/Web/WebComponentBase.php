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

    public const TYPES = [
        'alert',
        'avatar',
        'button_action',
        'button_link',
        'button_open_modal',
        'card',
        'calendar',
        'calendar_week',
        'console_log',
        'col',
        'divider',
        'div_html',
        'description',
        'description_item',
        'dropdown',
        'filter',
        'gantt',
        'icon',
        'iframe',
        'image',
        'loop',
        'list_item',
        'list_custom_object',
        'modal',
        'modal_page',
        'page_header',
        'pivot_table',
        'progress',
        'redirect',
        'result',
        'ribbon',
        'statistics',
        'tabs',
        'tabpane',
        'table',
        'tag',
        'tag_config_option',
        'typography_text',
        'typography_paragraph',
        'typography_title',
        'kpi_metrics_trend',
        'kpi_metrics_value',
        'kpi_metrics_series',
        'row',
        'statistic',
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
