<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class CampaignHitFilter extends ModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }

}

