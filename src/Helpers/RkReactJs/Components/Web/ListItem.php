<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentInterface;

class ListItem extends WebComponentBase implements ComponentInterface
{
    use ComponentHasChildrenComponentsTrait;

    const LIST_DEFAULT_PROPS = [];
    const ITEM_DEFAULT_PROPS = [];

    public static function create(array $children, $field = null, array $list_props = [], array $item_props = []): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('list_item')
            ->setPropsToComponent([
                'listProps' => array_merge(self::LIST_DEFAULT_PROPS, $list_props),
                'listItemProps' => array_merge(self::ITEM_DEFAULT_PROPS, $item_props),
            ]);
    }
}
