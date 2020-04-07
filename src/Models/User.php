<?php

namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Traits\Attributes\UserAttributesTrait;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;

/**
 * Rockapps\RkLaravel\Models\User
 *
 * @property-read Address $address
 * @property-read \Illuminate\Database\Eloquent\Collection|Address[] $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection|UserDevice[] $devices
 * @property-read int|null $devices_count
 * @property-write mixed $birth_date
 * @property-write mixed $document
 * @property-write mixed $gender
 * @property-write mixed $mobile
 * @property-write mixed $photo
 * @property-write mixed $telephone
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @mixin \Eloquent
 */
class User extends ModelBase
{
    use HasAddress, HasAddresses, UserAttributesTrait;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    const GENDER_MALE='MALE';
    const GENDER_FEMALE='FEMALE';

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

}
