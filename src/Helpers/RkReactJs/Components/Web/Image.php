<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web;

class Image extends WebComponentBase
{

    public static function create($field = null): self
    {
        return (new self($field))
            ->setType('image')
            ->setPropsToComponent([
                'preview' => false,
                'placeholder' => true,
                'fallback' => null
            ])
            ->setColsFullWidth();
    }

}
