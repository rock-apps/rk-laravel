<?php

namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\Exceptions\ResourceException;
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
 */
class Subscription extends ModelBase
{
    use HasPayer;
    use SubscriptionStateTrait;

    const GATEWAY_PAGARME = 'PAGARME';
    const GATEWAY_MANUAL = 'MANUAL';

    const STATUS_NOT_STARTED = 'NOT_STARTED';
    const STATUS_ACTIVE_MANUAL = 'ACTIVE_MANUAL';
    const STATUS_TRAILING = 'TRAILING';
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
        'plan_id',
        'subscriber',
        'subscribed_at',
        'expired_at',
    ];
    protected $fillable = [
        'status',
        'gateway',
        'mode',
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
        'mode' => 'required|in:RECURRENT,SINGLE,LIFETIME',
        'gateway' => 'required|in:PAGARME,MANUAL',
        'comments_operator' => 'nullable|string',
        'plan_id' => 'required|numeric',
        'subscriber_type' => 'required|string',
        'subscriber_id' => 'required|numeric',
        'subscribed_at' => 'nullable|date',
        'expired_at' => 'nullable|date',
        'current_period_start' => 'nullable|date',
        'current_period_end' => 'nullable|date',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a assinatura.',
        'error.not_found' => 'Assinatura não encontrada.',
    ];

    public static function boot()
    {
        parent::boot();
        self::saved(function (Plan $plan) {
            \var_dump('integrar assinatura com o pagarme');
        });
    }

    public function validate($rules = [])
    {
        if ($this->gateway === self::GATEWAY_MANUAL && $this->mode === self::MODE_RECURRENT) {
            throw new ResourceException('Não é possível ativar uma assinatura manual no modo recorrente.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME && $this->status === self::STATUS_ACTIVE_MANUAL) {
            throw new ResourceException('Não é possível ativar manualmente uma assinatura deste gateway.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME && $this->mode !== self::MODE_RECURRENT) {
            throw new ResourceException('Não é possível esse modo para este gateway.');
        }

        return parent::validate($rules);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'subscription_id', 'id');
    }

    public function plan()
    {
        return $this->hasOne(Plan::class);
    }

    public function subscriber()
    {
        return $this->morphTo('subscriber');
    }

    public function isActive()
    {
        return \in_array($this->status, [self::STATUS_ACTIVE_MANUAL, self::STATUS_TRAILING, self::STATUS_PAID]);
    }
}
