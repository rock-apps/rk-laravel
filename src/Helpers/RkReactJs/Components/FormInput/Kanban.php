<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class Kanban extends FormInputBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    const STYLE_KANBAN = ['backgroundColor' => 'white', 'padding' => 10];
    const STYLE_COLUMNS_TITLE = ['color' => 'black', 'margin' => 10, 'textAlign' => 'center', 'borderBottom' => '1px solid grey'];
    const STYLE_COLUMNS = ['backgroundColor' => '#fefefe', 'margin' => 10, 'width' => 300, 'minWidth' => 300, 'padding' => 2, 'borderRadius' => 6,'border'=>'1px solid grey'];
    const STYLE_ITEMS = ['backgroundColor' => 'red', 'marginTop' => 5, 'marginBotton' => 5,'borderRadius' => 6,'padding'=>5];

    public static function create($field, $model_key, $url, $url_action, iterable $columns): self
    {
        return (new self($field))->setType('kanban')
            ->setStyle()
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsUrlAction, $url_action)
            ->setKeyValue(self::rkReactJsModelKey, $model_key)
            ->setKeyValue(self::rkReactJsColumnsList, $columns);
    }

    public function setStyle(array $style_kanban = self::STYLE_KANBAN, array $style_columns = self::STYLE_COLUMNS, array $style_items = self::STYLE_ITEMS, array $style_columns_title = self::STYLE_COLUMNS_TITLE)
    {
        return $this->setPropsToComponent([
            'styleColumns' => $style_columns,
            'styleColumnsTitle' => $style_columns_title,
            'styleKanban' => $style_kanban,
            'styleItems' => $style_items,
        ]);
    }

}
