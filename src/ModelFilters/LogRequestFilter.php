<?php

namespace Rockapps\RkLaravel\ModelFilters;


use Rockapps\RkLaravel\Models\User;

class LogRequestFilter extends BaseModelFilter
{
    public $relations = [];

    public function setup()
    {
    }

    public function id($value)
    {
        return $this->where('id', $value);
    }

    public function user($value)
    {
        return $this->where('user_id', $value);
    }

    public function level($value)
    {
        return $this->where('level', $value);
    }

    public function url($value)
    {
        return $this->whereLike('url', $value);
    }

    public function method($value)
    {
        return $this->where('method', $value);
    }

    public function querystring($value)
    {
        return $this->whereLike('querystring', $value);
    }

    public function body($value)
    {
        return $this->whereLike('body', $value);
    }

    public function responseCode($value)
    {
        return $this->where('response_code', $value);
    }

    public function responseBody($value)
    {
        return $this->whereLike('response_body', $value);
    }

    public function extra($value)
    {
        return $this->whereLike('extra', $value);
    }

}
