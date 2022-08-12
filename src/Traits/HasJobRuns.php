<?php

namespace Rockapps\RkLaravel\Traits;

use Illuminate\Database\Eloquent\Collection;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\JobRun;

/**
 * Trait HasAddresses
 * @package Rockapps\RkLaravel\Traits
 *
 * @property Collection|Address[] $address
 */
trait HasJobRuns
{
    public function jobRuns()
    {
        return $this->morphMany(JobRun::class, 'related');
    }
}
