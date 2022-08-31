<?php

namespace Rockapps\RkLaravel\ModelFilters;

class ObjectOptionFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup(): self
    {
        return $this;
    }

    ###### REPLACE-FILTERS-START ######
	public function configOption($value){return $this->where('config_option_id', $value); }
	public function object($value){return $this->where('object_id', $value); }
	public function objectType($value){return $this->where('object_type', $value); }
	###### REPLACE-FILTERS-END ######
}

