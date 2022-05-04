<?php

namespace Rockapps\RkLaravel\ModelFilters;

use Rockapps\RkLaravel\ModelFilters\BaseModelFilter;

class ConfigOptionFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }

    public function q($value)
    {
        return $this->where('name', 'like', '%' . $value . '%')
            ->orWhere('key', 'like', '%' . $value . '%');
    }
    ###### REPLACE-FILTERS-START ######
	public function slug($value){return $this->whereLike('slug', $value); }
	public function type($value){return $this->whereLike('type', $value); }
	public function name($value){return $this->whereLike('name', $value); }
	public function shortName($value){return $this->whereLike('short_name', $value); }
	public function objectType($value){return $this->where('object_type', $value); }
	public function description($value){return $this->whereLike('description', $value); }
	public function active($value){return $this->whereBool('active', $value); }
	public function system($value){return $this->whereBool('system', $value); }
	public function readonly($value){return $this->whereBool('readonly', $value); }
	public function color($value){return $this->whereLike('color', $value); }
	public function backColor($value){return $this->whereLike('back_color', $value); }
	public function icon($value){return $this->whereLike('icon', $value); }
	public function iconFamily($value){return $this->whereLike('icon_family', $value); }
	public function parent($value){return $this->where('parent_id', $value); }
	public function image($value){return $this->where('image', $value); }
	public function sequence($value){return $this->where('sequence', $value); }
	public function meta($value){return $this->whereLike('meta', $value); }
	public function company($value){return $this->where('company_id', $value); }
	public function tenant($value){return $this->where('tenant_id', $value); }
	public function user($value){return $this->where('user_id', $value); }
	###### REPLACE-FILTERS-END ######
}

