<?php

namespace Rockapps\RkLaravel\ModelFilters;


use Rockapps\RkLaravel\Models\User;

class EmployeeFilter extends BaseModelFilter
{
    public $relations = [];

    public $blacklist = [];

    public function setup()
    {
    }

}
