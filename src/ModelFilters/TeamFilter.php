<?php

namespace Rockapps\RkLaravel\ModelFilters;


use Rockapps\RkLaravel\Constants\Constants;

class TeamFilter extends ConfigOptionFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this->where('type', Constants::CO_TIMES);
    }
}

