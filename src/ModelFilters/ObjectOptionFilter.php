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
	public function configOption($value){ if(is_array($value)) { return $this->whereIn('config_option_id', $value); } return $this->where('config_option_id', $value); }
	public function configOptionMin($value){return $this->where('config_option_id', '>=', $value); }
	public function configOptionMax($value){return $this->where('config_option_id', '<=', $value); }

	public function object($value){ if(is_array($value)) { return $this->whereIn('object_id', $value); } return $this->where('object_id', $value); }
	public function objectMin($value){return $this->where('object_id', '>=', $value); }
	public function objectMax($value){return $this->where('object_id', '<=', $value); }

	public function objectType($value){return $this->where('object_type', $value); }

	public function optionName($value){return $this->whereLike('option_name', $value); }

	###### REPLACE-FILTERS-END ######
}

