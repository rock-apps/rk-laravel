<?php

namespace Rockapps\RkLaravel\ModelFilters;


class AuditFilter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup()
    {
        return $this;
    }
    public function userType($value){ return $this->whereLike('user_type',$value); }
    public function user($value){ return $this->where('user_id',$value); }
    public function event($value){ return $this->whereLike('event',$value); }
    public function auditableType($value){ return $this->whereLike('auditable_type',$value); }
    public function auditable($value){ return $this->where('auditable_id',$value); }
    public function oldValues($value){ return $this->whereLike('old_values',$value); }
    public function newValues($value){ return $this->whereLike('new_values',$value); }
    public function url($value){ return $this->whereLike('url',$value); }
    public function ipAddress($value){ return $this->whereLike('ip_address',$value); }
    public function userAgent($value){ return $this->whereLike('user_agent',$value); }
    public function tags($value){ return $this->whereLike('tags',$value); }
}

