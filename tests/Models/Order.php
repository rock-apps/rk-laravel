<?php

namespace Rockapps\RkLaravel\Tests\Models;

use EloquentFilter\Filterable;
use Iben\Statable\Statable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasPayment;
use Rockapps\RkLaravel\Traits\Attributes\PurchaseableAttributesTrait;
use Rockapps\RkLaravel\Traits\States\PurchaseableStateTrait;

/**
 * Rockapps\RkLaravel\Tests\Models\Order
 *
 * @property-read \Rockapps\RkLaravel\Models\Address $address
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $owner
 * @property-read \Rockapps\RkLaravel\Models\Payment $payment
 * @property-read \Illuminate\Database\Eloquent\Collection|\Iben\Statable\Models\StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Order onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Order withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Tests\Models\Order withoutTrashed()
 * @mixin \Eloquent
 * @property int $id
 * @property float $value
 * @property string $status
 * @property string $gateway
 * @property string|null $comments_operator
 * @property int|null $address_id
 * @property string $owner_type
 * @property int $owner_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereCommentsOperator($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Tests\Models\Order whereValue($value)
 */
class Order extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, PurchaseableInterface
{
    use HasAddress, PurchaseableStateTrait, PurchaseableAttributesTrait, Statable, HasPayment, SoftDeletes, Auditable, Notifiable, Filterable;

    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    protected $attributes = [
        'status' => self::STATUS_PENDING
    ];

    public function CONFIRMED()
    {

    }

    public function PENDING()
    {

    }

    public function BLOCKED()
    {

    }

    public function isConfirmed()
    {
        return $this->status === PurchaseableInterface::STATUS_CONFIRMED;
    }

    protected function getGraph()
    {
        return 'purchaseable'; // the SM config to use
    }
}
