<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\Payer;

/**
 * Rockapps\RkLaravel\Tests\Models\Customer
 *
 * @property-read \Rockapps\RkLaravel\Models\Address $address
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Address[] $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\CreditCard[] $creditCards
 * @property-read int|null $credit_cards_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\UserDevice[] $devices
 * @property-read int|null $devices_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Payment[] $payments
 * @property-read int|null $payments_count
 * @property-write mixed $birth_date
 * @property-write mixed $document
 * @property-write mixed $gender
 * @property-write mixed $mobile
 * @property-write mixed $photo
 * @property-write mixed $telephone
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer query()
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
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCanPayWithBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCanPayWithBoleto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCanPayWithCash($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCanPayWithCc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereDocument($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer wherePgmCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereSuspended($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereVerificationToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereVerified($value)
 */
class Customer extends User implements PayerInterface
{
    use Payer, HasAddress;
    protected $table = 'users';
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();
        self::saved(function (Customer $customer) {
            // Não integrar aqui pois o usuário poderá ser criado sem as propriedades necessárias para criar no PagarMe
//            PagarMeCustomer::save($customer);
        });
    }

}
