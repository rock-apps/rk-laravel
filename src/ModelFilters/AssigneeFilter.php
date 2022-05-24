<?php

namespace Rockapps\RkLaravel\ModelFilters;

class AssigneeFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }
    public function assigneeType($value){ return $this->where('assignee_type',$value); }
    public function assignee($value){ return $this->where('assignee_id',$value); }
    public function objectType($value){ return $this->where('object_type',$value); }
    public function object($value){ return $this->where('object_id',$value); }
    public function canRead($value){ return $this->whereBool('can_read',$value); }
    public function canWrite($value){ return $this->whereBool('can_write',$value); }
}

