<?php

namespace Rockapps\RkLaravel\Models;

use Carbon\Carbon;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;

class User extends ModelBase
{
    use HasAddress, HasAddresses;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    /*
     *
     * RELATIONS
     *
     */

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }


    /*
     *
     * MUTATIONS
     *
     */


    public function setBirthDateAttribute($value)
    {
        $this->attributes['birth_date'] = Carbon::parse($value);
    }

    public function setDocumentAttribute($value)
    {
        $this->attributes['document'] = preg_replace('/[^0-9]/', '', $value);
    }

    public function setMobileAttribute($value)
    {
        $this->attributes['mobile'] = preg_replace('/[^0-9]/', '', $value);
    }

    public function setTelephoneAttribute($value)
    {
        $this->attributes['telephone'] = preg_replace('/[^0-9]/', '', $value);
    }

    public function setAddressZipcodeAttribute($value)
    {
        $this->attributes['address_zipcode'] = preg_replace('/[^0-9]/', '', $value);
    }

    public function setGenderAttribute($value)
    {
        $this->attributes['gender'] = Str::upper($value);
    }

    public function getFirstName()
    {
        if ($this->name)
            return explode(' ', $this->name)[0];
        return '';
    }
}
