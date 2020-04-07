<?php

namespace Rockapps\RkLaravel\Models;

use Carbon\Carbon;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeTransaction;
use Rockapps\RkLaravel\Interfaces\PayerInterface;

/**
 * Rockapps\RkLaravel\Models\Payment
 *
 * @property int $id
 * @property float $value
 * @property bool $async
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $paid_at
 * @property string $gateway
 * @property string|null $pgm_transaction_id
 * @property string|null $comments_operator
 * @property string|null $boleto_url
 * @property \Illuminate\Support\Carbon|null $boleto_expiration_date
 * @property string|null $boleto_barcode
 * @property string|null $boleto_instructions
 * @property int|null $credit_card_id
 * @property int|null $address_id
 * @property string $payer_type
 * @property int $payer_id
 * @property string|null $purchaseable_type
 * @property int|null $purchaseable_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Address $address
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read CreditCard|null $creditCard
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|Payment filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|Payment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Payment newQuery()
 * @method static \Illuminate\Database\Query\Builder|Payment onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Payment paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|Payment simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereAsync($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereBoletoBarcode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereBoletoExpirationDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereBoletoInstructions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereBoletoUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereCommentsOperator($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereCreditCardId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePayerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePayerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePgmTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePurchaseableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment wherePurchaseableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereValue($value)
 * @method static \Illuminate\Database\Query\Builder|Payment withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Payment withoutTrashed()
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $payer
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $purchaseable
 */
class Payment extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Notifiable, Filterable;

    const STATUS_NOT_STARTED = 'NOT_STARTED';
    const STATUS_PROCESSING = 'PROCESSING';
    const STATUS_AUTHORIZED = 'AUTHORIZED';
    const STATUS_PAID = 'PAID';
    const STATUS_REFUNDED = 'REFUNDED';
    const STATUS_WAITING_PAYMENT = 'WAITING_PAYMENT';
    const STATUS_PENDING_REFUND = 'PENDING_REFUND';
    const STATUS_REFUSED = 'REFUSED';
    const STATUS_CANCELED = 'CANCELED';
    const STATUSES = [
        self::STATUS_WAITING_PAYMENT,
        self::STATUS_PROCESSING,
        self::STATUS_AUTHORIZED,
        self::STATUS_PAID,
        self::STATUS_PENDING_REFUND,
        self::STATUS_REFUNDED,
        self::STATUS_REFUSED,
        self::STATUS_CANCELED
    ];
    const GATEWAY_CASH = 'CASH';
    const GATEWAY_PAGARME_CC = 'PAGARME_CC';
    const GATEWAY_PAGARME_BOLETO = 'PAGARME_BOLETO';
    const GATEWAY_FATURA = 'FATURA';
    const GATEWAY_BANK_TRANSFER = 'BANK_TRANSFER'; // Não será cadastrado!
    const GATEWAYS = [
        self::GATEWAY_PAGARME_CC,
        self::GATEWAY_PAGARME_BOLETO,
        self::GATEWAY_FATURA,
        self::GATEWAY_CASH,
        self::GATEWAY_BANK_TRANSFER,
    ];


    protected $casts = [
        'value' => 'float',
        'purchaseable_id' => 'int',
        'payer_id' => 'int',
        'credit_card_id' => 'int',
        'async' => 'bool',
    ];
    protected $dates = [
        'paid_at',
        'boleto_expiration_date',
    ];
    protected $attributes = [
        'status' => self::STATUS_NOT_STARTED
    ];
    protected $fillable = [
        'credit_card_id',
        'gateway',
        'comments_operator',
        'boleto_instructions',
        'boleto_expiration_date',
        'boleto_barcode',
        'value',
        'status',
        'pgm_transaction_id',
        'payer_id',
        'address_id',
        'payer_type',
        'purchaseable_id',
        'purchaseable_type',
    ];
    protected $rules = [
//        'address_id' => 'required|numeric|exists:addresses,address_id,id,{$address_id}',
        'payer_id' => 'required|numeric',
        'payer_type' => 'required|string',
//        'purchaseable_id' => 'sometimes|numeric',
//        'purchaseable_type' => 'sometimes|string',
        'value' => 'required|numeric|gt:0',
        'gateway' => 'required|string',
    ];
    protected $rulesRequest = [
        'payer_id' => 'required|numeric',
        'payer_type' => 'sometimes|string',
        'value' => 'required|numeric|gt:0',
        'gateway' => 'required|string|in:CASH,PAGARME-CC,PAGARME-BOLETO,BANK_TRANSFER',
        'comments_operator' => 'nullable|string',
    ];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o pagamento.',
        'error.not_found' => 'Pagamento não encontrado.',
        'address_id.required' => 'Endereço inválido.',
        'payer_type.required' => 'O pagador é obrigatório.',
        'payer_id.required' => 'O pagador é obrigatório.',
    ];

    public static function boot()
    {
        parent::boot();
        self::saving(function (Payment $payment) {

            $original_status = $payment->getOriginal('status');

            if (!$original_status || $original_status === $payment->status) return true;

            switch ($payment->status) {
                case Payment::STATUS_PAID:
                    $payment->changeStatusToPaid();
                    break;
                case Payment::STATUS_REFUSED:
                    $payment->changeStatusToRefused();
                    break;
            }
            return true;
        });
    }

    public function changeStatusToPaid($change_purchaseable = true)
    {
        $this->status = self::STATUS_PAID;
        $this->paid_at = Carbon::now();

        if (config('rk-laravel.payment.trigger_events')) {
            $class = config('rk-laravel.payment.event_payment_paid');
            event(new $class($this));
        }

        if ($change_purchaseable) {
            return $this->changePurchaseableStatus();
        }

        return true;
    }

    /** @noinspection PhpUndefinedMethodInspection */
    public function changePurchaseableStatus()
    {
        /*
         * Não verificar com $this->purchaseable pois ele vai chamar o relacionamento e disparar um erro caso o relacionamento não exista
         */
        if ($this->purchaseable_type) {

            if ($this->isPaid()) {
                $this->purchaseable->confirmPaid();
                return $this->purchaseable->save();
            } else {
                $this->purchaseable->confirmUnpaid();
                return $this->purchaseable->save();
            }
        }
        return true;
    }


    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }

    public function changeStatusToRefused($change_purchaseable = true)
    {
        $this->status = self::STATUS_REFUSED;
        $this->paid_at = null;

        if (config('rk-laravel.payment.trigger_events')) {
            $class = config('rk-laravel.payment.event_payment_refused');
            event(new $class($this));
        }

        if ($change_purchaseable) {
            return $this->changePurchaseableStatus();
        }

        return true;
    }

    public function validate($rules = [])
    {
        if ($this->creditCard && $this->creditCard->owner->id !== $this->payer->id) {
            $this->validationErrors->add('not_owner', 'Não possui permissão para realizar essa tarefa');
        }

        /** @var PayerInterface $payer */
        $payer = $this->payer;
        if (!$payer) {
            throw new ResourceException('Payer não definido.');
        }
        if ($this->gateway === Payment::GATEWAY_FATURA && !$payer->can_pay_with_boleto) {
            throw new ResourceException('O cliente não pode realizar pagamentos faturados.');
        }
        if ($this->gateway === Payment::GATEWAY_BANK_TRANSFER && !$payer->can_pay_with_bank) {
            throw new ResourceException('O cliente não pode realizar pagamentos com transferência.');
        }
        if ($this->gateway === Payment::GATEWAY_CASH && !$payer->can_pay_with_cash) {
            throw new ResourceException('O cliente não pode realizar pagamentos com dinheiro.');
        }
        if ($this->gateway === Payment::GATEWAY_PAGARME_CC && !$payer->can_pay_with_cc) {
            throw new ResourceException('O cliente não pode realizar pagamentos com cartão de crédito.');
        }
        if ($this->gateway === Payment::GATEWAY_PAGARME_BOLETO && !$payer->can_pay_with_boleto) {
            throw new ResourceException('O cliente não pode realizar pagamentos com boleto.');
        }
        if (!\in_array($this->gateway, self::GATEWAYS)) {
            throw new ResourceException('Tipo de pagamento inválido.');
        }
        return parent::validate($rules);
    }

    public function purchaseable()
    {
        return $this->morphTo('purchaseable');
    }

    public function payer()
    {
        return $this->morphTo('payer');
    }

    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class, 'credit_card_id', 'id');
    }

    public function address()
    {
        return $this->hasOne(Address::class, 'id', 'address_id');
    }

    public function changeStatusAndNotify($status)
    {
        $status = Str::upper($status);

        if ($status === self::STATUS_PAID) {
            $this->changeStatusToPaid();
        } elseif ($status === self::STATUS_REFUSED) {
            $this->changeStatusToRefused();
        } else {
            $this->status = $status;
        }
        return $this->save();
    }

    /**
     * @param $item_title
     * @return $this|Payment
     * @throws \Exception
     */
    public function charge($item_title)
    {
        switch ($this->gateway) {

            case Payment::GATEWAY_BANK_TRANSFER:
            case Payment::GATEWAY_CASH:
                $this->save();
                $this->changePurchaseableStatus();
                return $this;

            case Payment::GATEWAY_FATURA:
                // No modo fatura, não é criado um pagamento
                $this->changePurchaseableStatus();
                return $this;

            case Payment::GATEWAY_PAGARME_CC:
                $transaction = new PagarMeTransaction($this);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargeCC();

            case Payment::GATEWAY_PAGARME_BOLETO:
                $transaction = new PagarMeTransaction($this);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargeBoleto($this->boleto_expiration_date, $this->boleto_instructions);
        }
        throw new ResourceException('Tipo de pagamento inválido.');
    }

    /*
     *
     * MUTATORS
     *
     */

    public function cancel()
    {
        if ($this->pgm_transaction_id) {
            if ($this->gateway === self::GATEWAY_PAGARME_CC && in_array($this->status, [self::STATUS_PROCESSING, self::STATUS_PAID])) {
                return PagarMeTransaction::cancelTransaction($this);
            }
        }

        if (in_array($this->status, [
            self::STATUS_PAID,
            self::STATUS_PROCESSING,
            self::STATUS_NOT_STARTED,
        ])) {
            $this->status = self::STATUS_CANCELED;
            $this->paid_at = null;
            $this->save();
            $this->changePurchaseableStatus();
            return true;
        }
        return false;
    }

    public function getValueAsInt()
    {
        return number_format($this->value, 2, '', '');
    }

    public function setStatusAttribute($status)
    {
        $this->attributes['status'] = Str::upper($status);
    }

    public function setValueAttribute($value)
    {
        $this->attributes['value'] = round($value, 2);
    }

}
