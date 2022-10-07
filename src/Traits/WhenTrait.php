<?php

namespace Rockapps\RkLaravel\Traits;


trait WhenTrait
{
    public function when($true, \Closure $func):self
    {
        if($true) {
            $func($this);
        }
        return $this;
    }
}
