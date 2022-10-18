<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;

trait ComponentHasOnClick
{
    public array $onClick = [];

    public function setOnClickLink($link, $link_prop): self
    {
        $this->setKeyValue(self::onClick, [
            'method' => 'link',
            'link' => $link,
            'link_prop' => $link_prop,
        ]);
        return $this;
    }
}
