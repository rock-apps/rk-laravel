<?php

namespace Rockapps\RkLaravel\ModelFilters;

class VariantFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup(): self
    {
        return $this;
    }

    ###### REPLACE-FILTERS-START ######
	public function color($value){return $this->whereLike('color', $value); }

	public function description($value){return $this->whereLike('description', $value); }

	public function icon($value){return $this->whereLike('icon', $value); }

	public function iconFamily($value){return $this->whereLike('icon_family', $value); }

	public function image($value){return $this->whereLike('image', $value); }

	public function name($value){return $this->whereLike('name', $value); }

	public function sequence($value){ if(is_array($value)) { return $this->whereIn('sequence', $value); } return $this->where('sequence', $value); }
	public function sequenceMin($value){return $this->where('sequence', '>=', $value); }
	public function sequenceMax($value){return $this->where('sequence', '<=', $value); }

	public function style($value){return $this->whereLike('style', $value); }

	public function type($value){return $this->whereLike('type', $value); }

	public function url($value){return $this->whereLike('url', $value); }

	public function value($value){return $this->whereLike('value', $value); }

	public function valueCast($value){return $this->whereLike('value_cast', $value); }

	###### REPLACE-FILTERS-END ######
}

