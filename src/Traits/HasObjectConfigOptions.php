<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Rockapps\RkLaravel\Models\ObjectOption;

trait HasObjectConfigOptions
{
    public function configOptions(): MorphMany
    {
        return $this->morphMany(ObjectOption::class, 'object');
    }
}
