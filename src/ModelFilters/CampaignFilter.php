<?php

namespace Rockapps\RkLaravel\ModelFilters;

use EloquentFilter\ModelFilter;

class CampaignFilter extends ModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        $user = \Auth::getUser();

        if ($user & $user->company_id) {
            return $this->where('company_id', $user->company_id);
        }
        return $this->where('company_id', 0);
    }

}

