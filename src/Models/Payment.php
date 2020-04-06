<?php

namespace Rockapps\RkLaravel\Models;

use App\Exceptions\ResourceException;
use App\Exceptions\StoreResourceFailedException;
use App\Helpers\PagarMe;
use App\Helpers\PagarMeTransaction;
use App\Notifications\PaymentPaid;
use App\Notifications\PaymentRefused;
use App\Traits\Payable;
use Carbon\Carbon;
use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;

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
    const GATEWAY_FATURA = 'FATURA'; // Não será cadastrado!
    const GATEWAY_BANK_TRANSFER = 'BANK_TRANSFER';

    const GATEWAYS = [
        self::GATEWAY_PAGARME_CC,
        self::GATEWAY_PAGARME_BOLETO,
        self::GATEWAY_FATURA,
        self::GATEWAY_CASH,
        self::GATEWAY_BANK_TRANSFER,
    ];

    public static $rules = [
        'payable_id' => 'required|numeric',
        'payable_type' => 'required|string',
//        'relateable_id' => 'sometimes|numeric',
//        'relateable_type' => 'sometimes|string',
        'value' => 'required|numeric|gt:0',
        'gateway' => 'required|string',
    ];
    protected $casts = [
        'value' => 'float',
        'relateable_id' => 'int',
        'payable_id' => 'int',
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
        'pgm_payment_id', // id transaction/payment on gateway
        'payable_id',
        'payable_type',
        'relateable_id',
        'relateable_type',
    ];
    protected $rulesRequest = [
        'payable_id' => 'required|numeric',
        'payable_type' => 'sometimes|string',
        'value' => 'required|numeric|gt:0',
        'gateway' => 'required|string|in:CASH,PAGARME-CC,PAGARME-BOLETO,BANK_TRANSFER',
        'comments_operator' => 'nullable|string',
    ];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o pagamento.',
        'error.not_found' => 'Pagamento não encontrado.',
    ];

    public static function boot()
    {
        parent::boot();
        self::saving(function ($model) {
            /** @var Payment $model */
            if (!$model->validationErrors->isEmpty()) {
                throw new \Rockapps\RkLaravel\Exceptions\ResourceException($model->validationMessages['error.save'], $model->errors());
            }

        });
        self::created(function ($model) {
            /** @var Payment $model */
//            \Notification::send([$model], new PaymentCreated($model));
        });
        self::saved(function ($payment) {
            /** @var Payment $payment */

            $original_status = $payment->getOriginal('status');

            if (!$original_status || $original_status === $payment->status) return true;

            switch ($payment->status) {
                case Payment::STATUS_PAID:
                    $payment->notify(new PaymentPaid($payment));
                    break;
                case Payment::STATUS_REFUSED:
                    $payment->notify(new PaymentRefused($payment));
                    break;
            }
            return true;
        });
    }

    public function getValueAsInt()
    {
        return number_format($this->value, 2, '', '');
    }

    public function canView(User $user = null, $exception = false)
    {
        if ($user && $this->payable_id) {
            if ($user->id === $this->payable_id) return true;
        }
        if ($this->relateable) {
            if (method_exists($this->relateable, 'canView')) {
                return $this->relateable->canView($exception);
            }
        }
        return false;
    }

    public function validate(array $rules = array(), array $customMessages = array(), array $customAttributes = array())
    {
        if ($this->relateable_type) {
            if (!method_exists($this->relateable_type, 'confirmPaid')) {
                throw new StoreResourceFailedException("O objeto relacionado $this->relateable_type não possui o método 'confirmPaid'");
            }
            if (!method_exists($this->relateable_type, 'confirmUnpaid')) {
                throw new StoreResourceFailedException("O objeto relacionado $this->relateable_type não possui o método 'confirmUnpaid'");
            }
        }

        return parent::validate($rules, $customMessages, $customAttributes);
    }

    public function charge($item_title)
    {
        if (!$this->payable) {
            throw new ResourceException('Payable não definido.');
        }

        switch ($this->gateway) {
            case Payment::GATEWAY_FATURA:
                if (!$this->payable->can_pay_with_bb) {
                    throw new ResourceException('O cliente não pode realizar pagamentos faturados.');
                }
                // No modo fatura, não é criado um pagamento
                $this->changeRelatableStatusToPaid();
                return $this;

            case Payment::GATEWAY_BANK_TRANSFER:
                if (!$this->payable->can_pay_with_bank) {
                    throw new ResourceException('O cliente não pode realizar pagamentos com transferência.');
                }
                $this->saveOrException();
                $this->changeRelatableStatusToPaid();
                return $this;

            case Payment::GATEWAY_CASH:
                if (!$this->payable->can_pay_with_cash) {
                    throw new ResourceException('O cliente não pode realizar pagamentos com dinheiro.');
                }
                $this->saveOrException();
                $this->changeRelatableStatusToPaid();
                return $this;

            case Payment::GATEWAY_PAGARME_CC:

                $transaction = new PagarMeTransaction($this);
                $transaction->addItem("#" . $this->relateable_id ?: $this->relateable_id, $item_title);
                return $transaction->chargeCC();

            case Payment::GATEWAY_PAGARME_BOLETO:

                $transaction = new PagarMeTransaction($this);
                $transaction->addItem("#" . $this->relateable_id ?: $this->relateable_id, $item_title);
                return $transaction->chargeBoleto($this->boleto_expiration_date, $this->boleto_instructions);
        }
        throw new ResourceException('Tipo de pagamento inválido.');
    }

    public function changeRelatableStatusToPaid()
    {
        if ($this->relateable) {
            $this->relateable->confirmPaid(); // Já foi confirmada a existência do método no boot
            return $this->relateable->saveOrException();
        }
        return true;
    }

    public function cancel()
    {
        if ($this->pgm_payment_id) {
            if ($this->gateway === self::GATEWAY_PAGARME_CC && in_array($this->status, [self::STATUS_PROCESSING, self::STATUS_PAID])) {
                return PagarMe::cancelTransaction($this);
            }
        }

        if (in_array($this->status, [
            self::STATUS_PAID,
            self::STATUS_PROCESSING,
            self::STATUS_NOT_STARTED,
        ])) {
            $this->status = self::STATUS_CANCELED;
            return $this->saveOrException();
        }
        return false;
    }

    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }

    public function isExternalGateway()
    {
        return in_array($this->gateway, [self::GATEWAY_PAGARME_CC, self::GATEWAY_PAGARME_BOLETO]);
    }

    public function setStatusAttribute($status)
    {
        $this->attributes['status'] = Str::upper($status);
    }

    public function setValueAttribute($value)
    {
        $this->attributes['value'] = round($value, 2);
    }

    public function relateable()
    {
        return $this->morphTo('relateable');
    }

    public function payable()
    {
        return $this->morphTo('payable');
    }

    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class, 'credit_card_id', 'id');
    }

    public function changeStatusAndNotify($status)
    {
        $status = Str::upper($status);

        if ($status === self::STATUS_PAID) {
            return $this->changeStatusToPaid();
        } elseif ($status === self::STATUS_REFUSED) {
            return $this->changeStatusToRefused();
        }

        $this->status = $status;
        return $this->saveOrException();
    }

    public function changeStatusToPaid($change_relatable = true)
    {
        $this->status = self::STATUS_PAID;
        $this->paid_at = Carbon::now();
        $this->saveOrException();
        if ($change_relatable) {
            return $this->changeRelatableStatusToPaid();
        }

        return true;
    }

    public function changeStatusToRefused()
    {
        $this->status = self::STATUS_REFUSED;
        $this->paid_at = null;
        $this->saveOrException();

        if ($this->relateable) {
            $this->relateable->confirmUnpaid();
            return $this->relateable->saveOrException();
        }

        return true;
    }
}
