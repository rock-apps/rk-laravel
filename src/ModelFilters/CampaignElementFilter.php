<?php

namespace Rockapps\RkLaravel\ModelFilters;

class CampaignElementFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }

}

