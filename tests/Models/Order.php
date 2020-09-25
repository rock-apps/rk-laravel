<?php

namespace Rockapps\RkLaravel\Tests\Models;

use EloquentFilter\Filterable;
use Iben\Statable\Statable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\Attributes\PurchaseableAttributesTrait;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\HasPayment;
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
 * @method static \Illuminate\Database\Eloquent\Builder|Order filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Order newQuery()
 * @method static \Illuminate\Database\Query\Builder|Order onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Order paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Order query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|Order simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|Order withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Order withoutTrashed()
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
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereCommentsOperator($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Order whereValue($value)
 */
class Order extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable, PurchaseableInterface
{
    use Statable, HasPayment, SoftDeletes, Auditable, Notifiable, Filterable;
    use HasAddress, PurchaseableStateTrait, PurchaseableAttributesTrait;

    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    protected $casts = [
        'value' => 'float',
    ];

    protected $dates = [];

    protected $attributes = [
        'status' => self::STATUS_PENDING_PURCHASE
    ];

    protected $fillable = [
        'comments_operator',
        'value',
        'status',
        'address_id',
        'owner_id',
        'owner_type',
    ];

    protected $rules = [
//        'address_id' => 'required|numeric|exists:addresses,address_id,id,{$address_id}',
        'owner_id' => 'required|numeric',
        'owner_type' => 'required|string',
        'value' => 'required|numeric|gt:0',
//        'status' => 'required|string|in:CONFIRMED,PENDING,BLOCKED'
    ];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o pedido.',
        'error.not_found' => 'Pedido não encontrado.',
//        'address_id.required' => 'Endereço inválido.',
    ];

    public static function boot()
    {
        parent::boot();
//        self::saving(function (Parameter $parameter) {
//            cache()->forget('parameters.key.' . $parameter->key);
//            cache()->forget('parameters.all');
//        });
    }

    public function validate($rules = [])
    {
//        if ($this->status === Payment::GATEWAY_FATURA && !$payer->can_pay_with_boleto) {
//            throw new ResourceException('O cliente não pode realizar pagamentos faturados.');
//        }
        $this->rules['status'] = 'required|string|in:' . implode(',', [self::STATUS_CONFIRMED_PURCHASE, self::STATUS_PENDING_PURCHASE, self::STATUS_BLOCKED_PURCHASE]);
        return parent::validate($rules);
    }

    public function CONFIRMED_PURCHASE()
    {
        // Criar evento indicando a confirmação
    }

    public function PENDING_PURCHASE()
    {
        //
    }

    public function BLOCKED_PURCHASE()
    {
        // Criar evento indicando o bloqueio
    }

    public function isConfirmed()
    {
        return $this->status === PurchaseableInterface::STATUS_CONFIRMED_PURCHASE;
    }

    protected function getGraph()
    {
        return 'purchaseable'; // the SM config to use
    }
}
