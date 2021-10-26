<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class CampaignElementFilter extends ModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }

}

