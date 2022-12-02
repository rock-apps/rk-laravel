<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasChildrenComponentsTrait;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasStyleCondition;

class Card extends WebComponentBase
{
    use ComponentHasChildrenComponentsTrait;
    use ComponentHasStyleCondition {
        addStyleCondition as protected traitAddStyleCondition;
    }

    public static function create(array $children, $title = '', array $props = [], $field = null): self
    {
        return (new self($field))
            ->setChildComponents($children)
            ->setType('card')
            ->setPropsToComponent(array_merge($props, ['title' => $title]));
    }

    public function setExtraComponents(array $components = [])
    {
        return $this->setPropsToComponent([
            'extra' => collect($components)->map(function (ComponentBase $c) {
                return $c->exportToReact();
            })
        ]);
    }

    public function addStyleCondition($field, $operator, $type, $value = null, array $style = []): self
    {
        return $this->traitAddStyleCondition($field, $operator, $type, $value, ['style'=>$style], [
            'element' => 'component'
        ]);
    }

    public function addStyleConditionHead($field, $operator, $type, $value = null, array $style = []): self
    {
        return $this->traitAddStyleCondition($field, $operator, $type, $value, ['headStyle'=>$style], [
            'element' => 'component.title'
        ]);
    }

    public function addStyleConditionBody($field, $operator, $type, $value = null, array $style = []): self
    {
        return $this->traitAddStyleCondition($field, $operator, $type, $value, ['bodyStyle'=>$style], [
            'element' => 'component.body'
        ]);
    }

}
