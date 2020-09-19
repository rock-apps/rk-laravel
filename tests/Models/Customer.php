<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Traits\Like\CanLike;
use Rockapps\RkLaravel\Traits\Rate\CanRate;
use Rockapps\RkLaravel\Traits\Vote\CanVote;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Interfaces\CommenterInterface;
use Rockapps\RkLaravel\Interfaces\FavoriterInterface;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\Commenter;
use Rockapps\RkLaravel\Traits\Favoriter;
use Rockapps\RkLaravel\Traits\Geographical;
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
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer query()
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
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereBirthDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCanPayWithBank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCanPayWithBoleto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCanPayWithCash($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCanPayWithCc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereDocument($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereGender($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer wherePgmCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer wherePhoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereSuspended($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereVerificationToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereVerified($value)
 * @property int|null $company_id
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCompanyId($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Favorite[] $favorites
 * @property-read int|null $favorites_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Comment[] $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $likes
 * @property-read int|null $likes_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $ratings
 * @property-read int|null $ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Rating[] $votes
 * @property-read int|null $votes_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer distance($latitude, $longitude)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer geofence($latitude, $longitude, $inner_radius, $outer_radius)
 * @property int $reputation
 * @property-read \Illuminate\Database\Eloquent\Collection|\QCod\Gamify\Badge[] $badges
 * @property-read int|null $badges_count
 * @property-read \Rockapps\RkLaravel\Models\Configuration $configuration
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\QCod\Gamify\Reputation[] $reputations
 * @property-read int|null $reputations_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereReputation($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Role[] $roles
 * @property-read int|null $roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User withRole($role)
 * @property string|null $admin_comments
 * @property string|null $description
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User ofRole($role_name)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereAdminComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User withRoles($roles)
 * @property string|null $photo
 * @property string|null $birth_date
 * @property string|null $document
 * @property string|null $gender
 * @property string|null $mobile
 * @property string|null $invitation_code
 * @property string|null $telephone
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereInvitationCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\User whereLike($column, $value, $boolean = 'and')
 * @property float|null $longitude
 * @property float|null $latitude
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereLongitude($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Spatie\MediaLibrary\Models\Media[] $media
 * @property-read int|null $media_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\BankAccount[] $bankAccounts
 * @property-read int|null $bank_accounts_count
 * @property-read \Rockapps\RkLaravel\Models\BankRecipient|null $bankRecipient
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\BankTransfer[] $bankTransfers
 * @property-read int|null $bank_transfers_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Voucher[] $vouchers
 * @property-read int|null $vouchers_count
 * @property int $can_pay_with_balance
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Customer whereCanPayWithBalance($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\UserSocialAccount[] $socialAccounts
 * @property-read int|null $social_accounts_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Laravel\Passport\Client[] $clients
 * @property-read int|null $clients_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Laravel\Passport\Token[] $tokens
 * @property-read int|null $tokens_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\UserSocialAccount[] $linkedSocialAccounts
 * @property-read int|null $linked_social_accounts_count
 */
class Customer extends User implements PayerInterface, FavoriterInterface, CommenterInterface
{
    use Payer, HasAddress;
    use Favoriter;
    use CanRate, CanVote, CanLike;
    use Commenter;
    use Geographical;


    protected $table = 'users';
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();
        self::saved(function (Customer $customer) {
            if (!$customer->pgm_customer_id && $customer->document && $customer->birth_date) {
                PagarMeCustomer::save($customer);
            }
        });
    }

    public function company()
    {
        $this->hasOne(Company::class, 'id', 'company_id');
    }

    public function getBalance()
    {
        $payments_sum = $this->payments()
            ->where('status', Payment::STATUS_PAID)
            ->sum('value');
        $orders_sum = Order::whereStatus(Order::STATUS_CONFIRMED_PURCHASE)
            ->whereOwnerType(\get_class($this))
            ->whereOwnerId($this->id)
            ->sum('value');
        return $payments_sum - $orders_sum;
    }

    public function orders()
    {
        $this->morphedByMany(Order::class, 'owner');
    }
}
