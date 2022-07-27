<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Avatar extends WebComponentBase
{
    use ComponentHasTooltip;

    public static function create($field, $size = 50): self
    {
        return (new self($field))->setType('avatar')
            ->setPropsToComponent([
                'size' => $size,
            ]);
    }

}
