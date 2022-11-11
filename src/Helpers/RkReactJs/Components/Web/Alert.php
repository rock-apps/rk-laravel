<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Exceptions\ResourceException;

class Alert extends WebComponentBase
{
    public static function create(
        $message,
        $description = null,
        $type = 'info',
        $show_icon = true,
        $field = null
    ): self {
        if(!in_array($type,['success', 'info', 'warning', 'error'])) {
            throw new ResourceException("Tipo inválido de alerta: $type");
        }
        return (new self($field))->setType('alert')
            ->setPropsToComponent([
                'type' => $type,
                'message' => $message,
                'description' => $description,
                'showIcon' => $show_icon,
            ]);
    }

}
