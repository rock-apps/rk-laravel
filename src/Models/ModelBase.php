<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Database\Eloquent\Model;

class ModelBase extends Model
{
    // Disable Laravel's mass assignment protection
    protected $guarded = [];
}
