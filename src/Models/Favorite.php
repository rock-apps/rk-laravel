<?php

namespace Rockapps\RkLaravel\Models;


class Favorite extends ModelBase
{
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    public function favoriter()
    {
        return $this->morphTo('favoriter');
    }

    public function favoritable()
    {
        return $this->morphTo('favoritable');
    }

}
