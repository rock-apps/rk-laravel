<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

class Alert extends WebComponentBase
{
    public static function create(
        $message,
        $description = null,
        $type = 'info',
        $show_icon = true,
        $field = null
    ): self {
        return (new self($field))->setType('alert')
            ->setPropsToComponent([
                'type' => $type,
                'message' => $message,
                'description' => $description,
                'showIcon' => $show_icon,
            ]);
    }

}
