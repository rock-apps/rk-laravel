<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Interfaces\FavoritableInterface;
use Rockapps\RkLaravel\Interfaces\HasBankAccountInterface;
use Rockapps\RkLaravel\Interfaces\BankRecipientInterface;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\Favoritable;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasAddresses;
use Rockapps\RkLaravel\Traits\HasBankAccounts;
use Rockapps\RkLaravel\Traits\HasBankRecipient;
use Rockapps\RkLaravel\Traits\Subscriber;

/**
 * Rockapps\RkLaravel\Tests\Models\Company
 *
 * @property-read \Rockapps\RkLaravel\Models\Address $address
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Address[] $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\BankAccount[] $bankAccounts
 * @property-read int|null $bank_accounts_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company query()
 * @mixin \Eloquent
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Company whereUpdatedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Subscription[] $subscriptions
 * @property-read int|null $subscriptions_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\Favorite[] $favorites
 * @property-read int|null $favorites_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\BankTransfer[] $bankTransfers
 * @property-read int|null $bank_transfers_count
 * @property-read \Rockapps\RkLaravel\Models\BankRecipient $bankRecipient
 */
class Company extends ModelBase implements HasBankAccountInterface, FavoritableInterface, BankRecipientInterface
{
    use HasAddress, HasAddresses, HasBankAccounts, Subscriber;
    use HasBankRecipient;

    use Favoritable;
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    public function customers()
    {
        $this->hasMany(Customer::class, 'company_id', 'id');
    }
}
