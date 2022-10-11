<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFilter;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Filter;

class Kanban extends FormInputBase
{
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasFilter;

    public array $summary = [];

    public const STYLE_KANBAN = [
        'backgroundColor' => 'transparent',
        'padding' => 0,
        'overflow-x' => 'scroll',
        'minHeight' => '70vh',
        '::-webkit-scrollbar-track' => ['background' => 'red']
    ];
    public const STYLE_COLUMNS_TITLE = [
        'color' => '#535353',
        'margin' => '10px 10px 20px 10px',
        'padding' => '0px 10px ',
        'textAlign' => 'center'
    ];
    public const STYLE_COLUMNS = [
        'backgroundColor' => '#e8e8e8',
        'margin' => 10,
        'width' => 300,
        'minWidth' => 300,
        'padding' => 5,
        'border' => '1px solid #e8e8e8',
        'borderRadius' => '6px'
    ];
    public const STYLE_ITEMS = [
        'backgroundColor' => 'transparent',
        'marginTop' => 0,
        'marginBotton' => 0,
        'borderRadius' => 6,
        'padding' => 5
    ];

    public static function create($field, $model_key, $url, $url_action, iterable $columns): self
    {
        return (new self($field))->setType('kanban')
            ->setStyle()
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsUrlAction, $url_action)
            ->setKeyValue(self::rkReactJsModelKey, $model_key)
            ->setKeyValue(
                self::rkReactJsColumnsList,
                $columns
            )//            ->setKeyValue(self::rkReactJsColumnsListSummary, $summary)
            ;
    }

    public function setStyle(
        array $style_kanban = self::STYLE_KANBAN,
        array $style_columns = self::STYLE_COLUMNS,
        array $style_items = self::STYLE_ITEMS,
        array $style_columns_title = self::STYLE_COLUMNS_TITLE
    ) {
        return $this->setPropsToComponent([
            'styleColumns' => $style_columns,
            'styleColumnsTitle' => $style_columns_title,
            'styleKanban' => $style_kanban,
            'styleItems' => $style_items,
        ]);
    }

    public function addSummary($func, $field, $tooltip, $format_type)
    {
        $this->summary[] = [
            'func' => $func,
            'field' => $field,
            'tooltip' => $tooltip,
            'format_type' => $format_type
        ];
        return $this->setKeyValue(self::rkReactJsColumnsListSummary, $this->summary);
    }
}
