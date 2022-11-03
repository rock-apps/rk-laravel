<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasFilter;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\ComponentHasOnClickTypeRequest;

class Gantt extends WebComponentBase
{
    use ComponentHasFilter;
    use ComponentHasOnClickTypeRequest;

    public static function create($field, $url, $url_action): self
    {
        return (new self($field))->setType('gantt')
            ->setKeyValue(self::rkReactJsUrl, $url)
            ->setKeyValue(self::rkReactJsUrlAction, $url_action);
    }

}
