<?php

namespace Rockapps\RkLaravel\Helpers\RkReactJs\Components;


trait ComponentHasFixParams
{

    public function setFixParams($value): self
    {
        return $this->setKeyValue(self::rkReactJsFixParams, $value);
    }

}
