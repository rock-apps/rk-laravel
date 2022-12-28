<?php

namespace Rockapps\RkLaravel\ModelFilters;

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
	public function active($value){return $this->whereBool('active', $value); }

	public function backColor($value){return $this->whereLike('back_color', $value); }

	public function color($value){return $this->whereLike('color', $value); }

	public function company($value){ if(is_array($value)) { return $this->whereIn('company_id', $value); } return $this->where('company_id', $value); }
	public function companyMin($value){return $this->where('company_id', '>=', $value); }
	public function companyMax($value){return $this->where('company_id', '<=', $value); }

	public function description($value){return $this->whereLike('description', $value); }

	public function icon($value){return $this->whereLike('icon', $value); }

	public function iconFamily($value){return $this->whereLike('icon_family', $value); }

	public function image($value){ if(is_array($value)) { return $this->whereIn('image', $value); } return $this->where('image', $value); }
	public function imageMin($value){return $this->where('image', '>=', $value); }
	public function imageMax($value){return $this->where('image', '<=', $value); }

	public function name($value){return $this->whereLike('name', $value); }

	public function objectType($value){return $this->where('object_type', $value); }

	public function parent($value){ if(is_array($value)) { return $this->whereIn('parent_id', $value); } return $this->where('parent_id', $value); }
	public function parentMin($value){return $this->where('parent_id', '>=', $value); }
	public function parentMax($value){return $this->where('parent_id', '<=', $value); }

	public function readonly($value){return $this->whereBool('readonly', $value); }

	public function sequence($value){ if(is_array($value)) { return $this->whereIn('sequence', $value); } return $this->where('sequence', $value); }
	public function sequenceMin($value){return $this->where('sequence', '>=', $value); }
	public function sequenceMax($value){return $this->where('sequence', '<=', $value); }

	public function shortName($value){return $this->whereLike('short_name', $value); }

	public function slug($value){return $this->whereLike('slug', $value); }

	public function system($value){return $this->whereBool('system', $value); }

	public function tenant($value){ if(is_array($value)) { return $this->whereIn('tenant_id', $value); } return $this->where('tenant_id', $value); }
	public function tenantMin($value){return $this->where('tenant_id', '>=', $value); }
	public function tenantMax($value){return $this->where('tenant_id', '<=', $value); }

	public function type($value){return $this->whereLike('type', $value); }

	public function user($value){ if(is_array($value)) { return $this->whereIn('user_id', $value); } return $this->where('user_id', $value); }
	public function userMin($value){return $this->where('user_id', '>=', $value); }
	public function userMax($value){return $this->where('user_id', '<=', $value); }

	###### REPLACE-FILTERS-END ######
}

