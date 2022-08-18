<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasTooltip;

class Icon extends WebComponentBase
{
    use ComponentHasTooltip;

    public function __construct($field = null)
    {
        parent::__construct($field);
        $this->setCols(24, 24, 4, 4, 1);
    }

    public static function create($icon, $icon_family, $size = null, $color = null): self
    {
        return (new self())->setType('icon')
            ->setPropsToComponent([
                'icon_name' => $icon,
                'icon_family' => $icon_family,
                'size' => $size,
                'color' => $color,
            ]);
    }

    public static function createFA($icon, ?int $size = null, $color = null): self
    {
        return (new self())->setType('icon')
            ->setPropsToComponent([
                'icon_name' => $icon,
                'icon_family' => 'FontAwesomeIcon',
                'size' => $size,
                'color' => $color,
            ]);
    }

}
