<?php

namespace Rockapps\RkLaravel\Models;

use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use QCod\Gamify\Gamify;
use Rockapps\RkLaravel\Notifications\UserResetPassword;
use Rockapps\RkLaravel\Traits\Attributes\UserAttributesTrait;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;
use Rockapps\RkLaravel\Traits\HasConfiguration;
use Zizaco\Entrust\Traits\EntrustUserTrait;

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
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $remember_token
 * @property string $suspended
 * @property string $verified
 * @property string|null $verification_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $pgm_customer_id
 * @property int $can_pay_with_boleto
 * @property int $can_pay_with_bank
 * @property int $can_pay_with_cash
 * @property int $can_pay_with_cc
 * @method static \Illuminate\Database\Eloquent\Builder|User whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCanPayWithBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCanPayWithBoleto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCanPayWithCash($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCanPayWithCc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDocument($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePgmCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSuspended($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereVerificationToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereVerified($value)
 * @property int|null $company_id
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCompanyId($value)
 * @property int $reputation
 * @property-read \Illuminate\Database\Eloquent\Collection|\QCod\Gamify\Badge[] $badges
 * @property-read int|null $badges_count
 * @property-read Configuration $configuration
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\QCod\Gamify\Reputation[] $reputations
 * @property-read int|null $reputations_count
 * @method static \Illuminate\Database\Eloquent\Builder|User whereReputation($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|Role[] $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|User withRole($role)
 */
class User extends ModelBase
{
    use HasAddress, HasAddresses, UserAttributesTrait;
    use HasConfiguration;
    use EntrustUserTrait;
    use Notifiable, Gamify;
    // Disable Laravel's mass assignment protection
    const GENDER_MALE = 'MALE';
    const GENDER_FEMALE = 'FEMALE';
    protected $guarded = [];

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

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

    public function setGenderAttribute($value)
    {
        $this->attributes['gender'] = Str::upper($value);
    }

    public function getFirstName()
    {
        if ($this->name) return explode(' ', $this->name)[0];
        return '';
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new UserResetPassword($token));
    }

    /**
     * Scope a query to only include users of a given role.
     *
     * @param Builder $query
     * @param mixed $role_name
     * @return Builder
     */
    public function scopeOfRole($query, $role_name)
    {
        $role = \Rockapps\RkLaravel\Models\Role::findOrFailByName($role_name);
        return $query->whereHas('roles', function (Builder $query) use ($role) {
            $query->where('name', '=', $role->name);
        });
    }

    /**
     *Filtering users according to their role
     *
     * @param Builder $query
     * @param $roles
     * @return Builder
     */
    public function scopeWithRoles($query, $roles)
    {
        return $query->whereHas('roles', function (Builder $query) use ($roles) {
            $query->whereIn('name', $roles);
        });
    }
}
