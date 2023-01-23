<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\WebComponentBase;

class Redirect extends WebComponentBase
{
    public static function urlInternal($link, $link_prop = null): self
    {
        if ($link[0] !== '/') {
            $link = '/' . $link;
        }

        return (new self())->setType('redirect')
            ->setPropsToComponent([
                'link' => $link,
                'link_prop' => $link_prop,
            ]);
    }

    public static function urlExternal($url): self
    {
        return (new self())->setType('redirect')
            ->setPropsToComponent([
                'link' => null,
                'link_prop' => $url,
            ]);
    }

}
