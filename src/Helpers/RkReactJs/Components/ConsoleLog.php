<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

class ConsoleLog extends WebComponentBase
{
    public static function log($data): self {

        return (new self())->setType('console_log')
            ->setPropsToComponent([
                'data' => $data,
            ]);
    }

}
