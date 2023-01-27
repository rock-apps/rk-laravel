<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Progress extends WebComponentBase
{
    use ComponentHasTooltip;

    public static function create($field,array $props = []): self
    {
        return (new self($field))->setType('progress')
            ->setPropsToComponent($props);
    }

    public function setStrokeColorField($field)
    {
        return $this->setPropsToComponent([
            'strokeColorField' => $field
        ]);
    }
}
