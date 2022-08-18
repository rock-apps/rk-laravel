<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentBase;

class Result extends WebComponentBase
{
    public static function create($title, $status = 'info', $subtitle = null, $extra = [], $field = null): self
    {
        $export = [];
        foreach ($extra as $item) {
            if (!($item instanceof ComponentBase)) {
                throw new ResourceException('O componente precisa ser um BaseComponent');
            }
            $export[] = $item->exportToReact();
        }
        return (new self($field))->setType('result')
            ->setPropsToComponent([
                'title' => $title,
                'status' => $status,
                'subTitle' => $subtitle,
                'extra' => $export,
            ]);
    }

    public function setIcon(Icon $icon): self
    {
        return $this->setPropsToComponent(['icon' => $icon->exportToReact()]);
    }

}
