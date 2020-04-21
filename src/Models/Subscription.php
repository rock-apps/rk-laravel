<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Iben\Statable\Statable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeSubscription;
use Rockapps\RkLaravel\Traits\HasPayer;
use Rockapps\RkLaravel\Traits\States\SubscriptionStateTrait;

/**
 * Rockapps\RkLaravel\Models\Subscription
 *
 * @property int $id
 * @property string $status
 * @property string|null $comments_operator
 * @property int|null $plan_id
 * @property string $subscriber_type
 * @property int $subscriber_id
 * @property string $payer_type
 * @property int $payer_id
 * @property \Illuminate\Support\Carbon|null $subscribed_at
 * @property \Illuminate\Support\Carbon|null $expired_at
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $payer
 * @property-read \Illuminate\Database\Eloquent\Collection|Payment[] $payments
 * @property-read int|null $payments_count
 * @property-read Plan $plan
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $subscriber
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription query()
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCommentsOperator($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereExpiredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePayerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePlanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereSubscribedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereSubscriberId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereSubscriberType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property string $mode
 * @property string $gateway
 * @property string|null $pgm_subscription_id
 * @property \Illuminate\Support\Carbon|null $current_period_start
 * @property \Illuminate\Support\Carbon|null $current_period_end
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCurrentPeriodEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCurrentPeriodStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePgmSubscriptionId($value)
 * @property string $payment_method
 * @property int|null $credit_card_id
 * @property-read CreditCard $creditCard
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription whereCreditCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Subscription wherePaymentMethod($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\Iben\Statable\Models\StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Subscription whereLike($column, $value, $boolean = 'and')
 */
class Subscription extends ModelBase
{
    use HasPayer, Statable, Filterable;
    use SubscriptionStateTrait;

    const GATEWAY_PAGARME = 'PAGARME';
    const GATEWAY_MANUAL = 'MANUAL';

    const PAYMENT_METHOD_CREDIT_CARD = 'CREDIT_CARD';
    const PAYMENT_METHOD_BOLETO = 'BOLETO';
    const PAYMENT_METHOD_FREE = 'FREE';

    const STATUS_NOT_STARTED = 'NOT_STARTED';
    const STATUS_ACTIVE_MANUAL = 'ACTIVE_MANUAL';
    const STATUS_TRIALING = 'TRIALING';
    const STATUS_PAID = 'PAID';
    const STATUS_PENDING_PAYMENT = 'PENDING_PAYMENT';
    const STATUS_UNPAID = 'UNPAID';
    const STATUS_CANCELED = 'CANCELED';
    const STATUS_ENDED = 'ENDED';

    const MODE_RECURRENT = 'RECURRENT';
    const MODE_SINGLE = 'SINGLE';
    const MODE_LIFETIME = 'LIFETIME';

    protected $guarded = [];
    protected $dates = [
        'subscribed_at',
        'expired_at',
        'current_period_start',
        'current_period_end',
    ];
    protected $attributes = [
        'status' => Subscription::STATUS_NOT_STARTED,
//        'payment_method',
//        'plan_id',
//        'subscriber',
//        'subscribed_at',
//        'expired_at',
    ];
    protected $fillable = [
        'status',
        'gateway',
        'mode',
        'payment_method',
        'comments_operator',
        'plan_id',
        'subscriber_type',
        'subscriber_id',
        'subscribed_at',
        'expired_at',
        'current_period_start',
        'current_period_end',
    ];
    protected $rules = [
        'status' => 'required',
        'payment_method' => 'required|in:CREDIT_CARD,BOLETO,FREE',
        'mode' => 'required',
        'gateway' => 'required|in:PAGARME,MANUAL',
        'comments_operator' => 'nullable|string',
        'plan_id' => 'required|numeric',
        'subscriber_type' => 'required|string',
        'subscriber_id' => 'required|numeric',
        'subscribed_at' => 'nullable|date',
        'expired_at' => 'nullable|date',
        'current_period_start' => 'required|date',
        'current_period_end' => 'nullable|date',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a assinatura.',
        'error.not_found' => 'Assinatura não encontrada.',
    ];

    public function __construct(array $attributes = array())
    {
        $this->setRawAttributes(array_merge($this->attributes, array(
            'current_period_start' => now()
        )), true);
        parent::__construct($attributes);
    }

    public static function boot()
    {
        parent::boot();
        self::saved(function (Subscription $subscription) {
            if (!$subscription->pgm_subscription_id && $subscription->gateway === self::GATEWAY_PAGARME) {
                PagarMeSubscription::save($subscription);
            }
        });
    }


    public function validate($rules = [])
    {
        if ($this->gateway === self::GATEWAY_PAGARME) {
            if (!\in_array($this->payment_method, [self::PAYMENT_METHOD_CREDIT_CARD, self::PAYMENT_METHOD_BOLETO])) {
                throw new ResourceException('Este método de pagamento não é permitido para este gateway.');
            }
            if ($this->mode !== self::MODE_RECURRENT) {
                throw new ResourceException('Este modo não é permitido para este gateway.');
            }
        }

        return parent::validate($rules);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'subscription_id', 'id');
    }

    public function plan()
    {
//        return $this->hasOne(Plan::class,'id','plan_id');
        return $this->belongsTo(Plan::class);
    }

    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class);
    }

    public function subscriber()
    {
        return $this->morphTo('subscriber');
    }

    public function isActive()
    {
        if ($this->status === self::STATUS_ACTIVE_MANUAL) return true;

        if (\in_array($this->status, [self::STATUS_TRIALING, self::STATUS_PAID])) {
            if ($this->current_period_end >= now()) {
                return true;
            }
        }
        return false;
    }

    public function syncWithGateway()
    {
        return PagarMeSubscription::sync($this);
    }

    protected function getGraph()
    {
        return 'subscription'; // the SM config to use
    }
}
