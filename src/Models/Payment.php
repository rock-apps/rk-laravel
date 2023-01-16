<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use Google\Exception;
use GuzzleHttp\Exception\GuzzleException;
use Iben\Statable\Models\StateHistory;
use Iben\Statable\Statable;
use Illuminate\Container\EntryNotFoundException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Notifications\DatabaseNotificationCollection;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Iap\GooglePayment;
use Rockapps\RkLaravel\Helpers\Iap\IosPayment;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeTransaction;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Interfaces\PurchaseableInterface;
use Rockapps\RkLaravel\ModelFilters\PaymentFilter;
use Rockapps\RkLaravel\Traits\Attributes\PaymentAttributesTrait;
use Rockapps\RkLaravel\Traits\States\PaymentStateTrait;
use SM\SMException;

use function in_array;

/**
 * Rockapps\RkLaravel\Models\Payment
 *
 * @property int $id
 * @property float $value
 * @property bool $async
 * @property string $status
 * @property Carbon|null $paid_at
 * @property string $gateway
 * @property string|null $pgm_transaction_id
 * @property string|null $comments_operator
 * @property string|null $boleto_url
 * @property Carbon|null $boleto_expiration_date
 * @property string|null $boleto_barcode
 * @property string|null $boleto_instructions
 * @property int|null $credit_card_id
 * @property int|null $address_id
 * @property string $payer_type
 * @property int $payer_id
 * @property string|null $purchaseable_type
 * @property int|null $purchaseable_id
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Address $address
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read CreditCard|null $creditCard
 * @property-read DatabaseNotificationCollection|DatabaseNotification[] $notifications
 * @property-read int|null $notifications_count
 * @method static Builder|Payment filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static Builder|Payment newModelQuery()
 * @method static Builder|Payment newQuery()
 * @method static \Illuminate\Database\Query\Builder|Payment onlyTrashed()
 * @method static Builder|Payment paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Payment query()
 * @method static bool|null restore()
 * @method static Builder|Payment simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|Payment whereAddressId($value)
 * @method static Builder|Payment whereAsync($value)
 * @method static Builder|Payment whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|Payment whereBoletoBarcode($value)
 * @method static Builder|Payment whereBoletoExpirationDate($value)
 * @method static Builder|Payment whereBoletoInstructions($value)
 * @method static Builder|Payment whereBoletoUrl($value)
 * @method static Builder|Payment whereCommentsOperator($value)
 * @method static Builder|Payment whereCreatedAt($value)
 * @method static Builder|Payment whereCreditCardId($value)
 * @method static Builder|Payment whereDeletedAt($value)
 * @method static Builder|Payment whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|Payment whereGateway($value)
 * @method static Builder|Payment whereId($value)
 * @method static Builder|Payment whereLike($column, $value, $boolean = 'and')
 * @method static Builder|Payment wherePaidAt($value)
 * @method static Builder|Payment wherePayerId($value)
 * @method static Builder|Payment wherePayerType($value)
 * @method static Builder|Payment wherePgmTransactionId($value)
 * @method static Builder|Payment wherePurchaseableId($value)
 * @method static Builder|Payment wherePurchaseableType($value)
 * @method static Builder|Payment whereStatus($value)
 * @method static Builder|Payment whereUpdatedAt($value)
 * @method static Builder|Payment whereValue($value)
 * @method static \Illuminate\Database\Query\Builder|Payment withTrashed()
 * @method static \Illuminate\Database\Query\Builder|Payment withoutTrashed()
 * @mixin Eloquent
 * @property-read Model|Eloquent $payer
 * @property-read Model|Eloquent $purchaseable
 * @property-read Collection|StateHistory[] $stateHistory
 * @property-read int|null $state_history_count
 * @property int|null $subscription_id
 * @property-read \Rockapps\RkLaravel\Models\Subscription $subscription
 * @method static Builder|\Rockapps\RkLaravel\Models\Payment whereSubscriptionId($value)
 * @property string $direction
 * @method static Builder|\Rockapps\RkLaravel\Models\Payment whereDirection($value)
 * @property-read Collection|\Rockapps\RkLaravel\Models\BankTransfer[] $bankTransfers
 * @property-read int|null $bank_transfers_count
 * @property int $change_purchaseable_state
 * @method static Builder|\Rockapps\RkLaravel\Models\Payment whereChangePurchaseableState($value)
 * @property string|null $iap_receipt_id
 * @property string|null $apple_transaction_id
 * @method static Builder|Payment whereAppleTransactionId($value)
 * @method static Builder|Payment whereIapReceiptId($value)
 * @property string|null $iap_product_id
 * @method static Builder|Payment whereIapProductId($value)
 * @property Carbon|null $pix_expiration_date
 * @property string|null $pix_qr_code
 * @method static Builder|Payment wherePixExpirationDate($value)
 * @method static Builder|Payment wherePixQrCode($value)
 * @property string|null $google_order_id
 * @method static Builder|Payment whereGoogleOrderId($value)
 * @property int|null $product_id
 * @property-read \Rockapps\RkLaravel\Models\Product|null $product
 * @method static Builder|Payment whereProductId($value)
 * @property int|null $company_id
 * @property-read \Rockapps\RkLaravel\Models\Company|null $company
 * @method static Builder|Payment whereCompanyId($value)
 * @property int|null $payment_method_id
 * @property-read \Rockapps\RkLaravel\Models\PaymentMethod|null $paymentMethod
 * @method static Builder|Payment wherePaymentMethodId($value)
 * @property string|null $link_expiration_date
 * @property string|null $link_url
 * @property string|null $pgm_link_id
 * @property string|null $meta
 * @method static Builder|Payment whereLinkExpirationDate($value)
 * @method static Builder|Payment whereLinkUrl($value)
 * @method static Builder|Payment whereMeta($value)
 * @method static Builder|Payment wherePgmLinkId($value)
 */
class Payment extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Notifiable, Statable;
    use PaymentStateTrait;
    use PaymentAttributesTrait;

    public const STATUS_NOT_STARTED = 'NOT_STARTED';
    public const STATUS_PROCESSING = 'PROCESSING';
    public const STATUS_AUTHORIZED = 'AUTHORIZED';
    public const STATUS_PAID = 'PAID';
    public const STATUS_ACTIVE = 'ACTIVE'; // Link de Pagamento
    public const STATUS_REFUNDED = 'REFUNDED';
    public const STATUS_WAITING_PAYMENT = 'WAITING_PAYMENT';
    public const STATUS_PENDING_REFUND = 'PENDING_REFUND';
    public const STATUS_REFUSED = 'REFUSED';
    public const STATUS_CANCELED = 'CANCELED';
    public const STATUSES = [
        self::STATUS_WAITING_PAYMENT,
        self::STATUS_PROCESSING,
        self::STATUS_AUTHORIZED,
        self::STATUS_PAID,
        self::STATUS_ACTIVE,
        self::STATUS_PENDING_REFUND,
        self::STATUS_REFUNDED,
        self::STATUS_REFUSED,
        self::STATUS_CANCELED
    ];
    public const STATUS_NAME = [
        self::STATUS_NOT_STARTED => 'Não Iniciado',
        self::STATUS_WAITING_PAYMENT => 'Aguardando Pagamento',
        self::STATUS_PROCESSING => 'Processando',
        self::STATUS_AUTHORIZED => 'Autorizado',
        self::STATUS_ACTIVE => 'Em Andamento',
        self::STATUS_PAID => 'Pago',
        self::STATUS_PENDING_REFUND => 'Pendente Reembolso',
        self::STATUS_REFUNDED => 'Reembolsado',
        self::STATUS_REFUSED => 'Recusado',
        self::STATUS_CANCELED => 'Cancelado'
    ];
    public const GATEWAY_CASH = 'CASH';
    public const GATEWAY_PAGARME_CC = 'PAGARME_CC'; // O cartão é salvo na base de creditcards
    public const GATEWAY_PAGARME_CC_DIRECT = 'PAGARME_CC_DIRECT'; // Os dados do cartão são passados manualmente
    public const GATEWAY_PAGARME_BOLETO = 'PAGARME_BOLETO';
    public const GATEWAY_PAGARME_PIX = 'PAGARME_PIX';
    public const GATEWAY_PAGARME_LINK = 'PAGARME_LINK';
    public const GATEWAY_FATURA = 'FATURA';
    public const GATEWAY_BANK_TRANSFER = 'BANK_TRANSFER'; // Não será cadastrado!
    public const GATEWAY_BALANCE = 'BALANCE'; // Não será cadastrado!
    public const GATEWAY_MANUAL = 'MANUAL'; // Não será cadastrado!
    public const GATEWAY_METHOD_IAP_APPLE = 'IAP_APPLE';
    public const GATEWAY_METHOD_IAP_GOOGLE = 'IAP_GOOGLE';
    public const GATEWAY_VOUCHER = 'VOUCHER';
    public const GATEWAYS = [
        self::GATEWAY_PAGARME_CC,
        self::GATEWAY_PAGARME_CC_DIRECT,
        self::GATEWAY_PAGARME_BOLETO,
        self::GATEWAY_PAGARME_PIX,
        self::GATEWAY_PAGARME_LINK,
        self::GATEWAY_FATURA,
        self::GATEWAY_CASH,
        self::GATEWAY_BANK_TRANSFER,
        self::GATEWAY_BALANCE,
        self::GATEWAY_METHOD_IAP_APPLE,
        self::GATEWAY_METHOD_IAP_GOOGLE,
        self::GATEWAY_MANUAL,
        self::GATEWAY_VOUCHER,
    ];

    public const GATEWAY_NAME = [
        self::GATEWAY_PAGARME_CC => 'Cartão de Crédito Cadastrado (Pagar.Me)',
        self::GATEWAY_PAGARME_CC_DIRECT => 'Cartão de Crédito Direto (Pagar.Me)',
        self::GATEWAY_PAGARME_BOLETO => 'Boleto (Pagar.Me)',
        self::GATEWAY_PAGARME_PIX => 'PIX (Pagar.Me)',
        self::GATEWAY_PAGARME_LINK => 'Link de Pagamento (Pagar.Me)',
        self::GATEWAY_FATURA => 'Fatura',
        self::GATEWAY_CASH => 'Dinheiro',
        self::GATEWAY_BANK_TRANSFER => 'Transferência Bancária',
        self::GATEWAY_BALANCE => 'Saldo me Conta',
        self::GATEWAY_METHOD_IAP_APPLE => 'IAP Apple',
        self::GATEWAY_METHOD_IAP_GOOGLE => 'IAP Google',
        self::GATEWAY_MANUAL => 'Manual',
        self::GATEWAY_VOUCHER => 'Voucher',
    ];

    public const DIRECTION_INCOME = 'INCOME';
    public const DIRECTION_OUTCOME = 'OUTCOME';
    public const DIRECTIONS = [
        self::DIRECTION_INCOME,
        self::DIRECTION_OUTCOME,
    ];

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'address_id' => 'int',
		'async' => 'bool',
		'change_purchaseable_state' => 'bool',
		'company_id' => 'int',
		'credit_card_id' => 'int',
		'id' => 'int',
		'meta' => 'array',
		'payer_id' => 'int',
		'payment_method_id' => 'int',
		'product_id' => 'int',
		'purchaseable_id' => 'int',
		'subscription_id' => 'int',
		'value' => 'float',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'boleto_expiration_date',
		'created_at',
		'deleted_at',
		'link_expiration_date',
		'paid_at',
		'pix_expiration_date',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'address_id',
		'apple_transaction_id',
		'async',
		'boleto_barcode',
		'boleto_expiration_date',
		'boleto_instructions',
		'boleto_url',
		'change_purchaseable_state',
		'comments_operator',
		'company_id',
		'credit_card_id',
		'direction',
		'gateway',
		'google_order_id',
		'iap_product_id',
		'iap_receipt_id',
		'link_expiration_date',
		'link_url',
		'meta',
		'paid_at',
		'payer_id',
		'payer_type',
		'payment_method_id',
		'pgm_link_id',
		'pgm_transaction_id',
		'pix_expiration_date',
		'pix_qr_code',
		'product_id',
		'purchaseable_id',
		'purchaseable_type',
		'status',
		'subscription_id',
		'value',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'address_id' => 'nullable|numeric',
		'apple_transaction_id' => 'nullable',
		'async' => 'required|bool',
		'boleto_barcode' => 'nullable',
		'boleto_expiration_date' => 'nullable|date',
		'boleto_instructions' => 'nullable',
		'boleto_url' => 'nullable',
		'change_purchaseable_state' => 'required|bool',
		'comments_operator' => 'nullable|max:191',
		'company_id' => 'nullable|numeric',
		'credit_card_id' => 'nullable|numeric',
		'direction' => 'required|max:191',
		'gateway' => 'required|max:191',
		'google_order_id' => 'nullable',
		'iap_product_id' => 'nullable',
		'iap_receipt_id' => 'nullable',
		'link_expiration_date' => 'nullable|date',
		'link_url' => 'nullable|max:1000',
		'meta' => 'nullable',
		'paid_at' => 'nullable|date',
		'payer_id' => 'required|numeric',
		'payer_type' => 'required|max:191',
		'payment_method_id' => 'nullable|numeric',
		'pgm_link_id' => 'nullable|max:1000',
		'pgm_transaction_id' => 'nullable|max:191',
		'pix_expiration_date' => 'nullable|date',
		'pix_qr_code' => 'nullable',
		'product_id' => 'nullable|numeric',
		'purchaseable_id' => 'nullable|numeric',
		'purchaseable_type' => 'nullable|max:191',
		'status' => 'required|max:191',
		'subscription_id' => 'nullable|numeric',
		'value' => 'required|numeric',
		###### REPLACE-RULES-END ######
//        'address_id' => 'required|numeric|exists:addresses,id,address_id,{$address_id}', # Vai verificar se já existe na tabela. Now testes, ainda não salvou na base.
        'value' => 'required|numeric|gt:0',
        'product_id' => 'nullable|numeric|exists:products,id',
        'company_id' => 'nullable|numeric|exists:companies,id',
        'payment_method_id' => 'nullable|numeric|exists:payment_methods,id',
    ];

    protected $guarded = [];

    protected $attributes = [
        'status' => self::STATUS_NOT_STARTED,
        'async' => false,
        'change_purchaseable_state' => true,
        'direction' => self::DIRECTION_INCOME,
    ];
    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o pagamento.',
        'error.not_found' => 'Pagamento não encontrado.',
        'address_id.required' => 'Endereço inválido.',
        'payer_type.required' => 'O pagador é obrigatório.',
        'payer_id.required' => 'O pagador é obrigatório.',
    ];

    public function modelFilter(): ?string
    {
        return $this->provideFilter(config('rk-laravel.payment.filter', PaymentFilter::class));
    }

    public function validate($rules = []): bool
    {
        # TODO Verificar se o Parameters permite que o sistema aceite pagamento nos meios.

        $rules['gateway'] = ['required', 'string', Rule::in(self::GATEWAYS)];

        if ($this->creditCard && $this->creditCard->owner->id !== $this->payer->id) {
            $this->validationErrors->add('not_owner', 'Este cartão não pertence a este pagador.');
        }

        /** @var PayerInterface $payer */
        $payer = $this->payer;
        if (!$payer) {
            throw new ResourceException('Payer não definido.');
        }
        if ($this->gateway === self::GATEWAY_BALANCE && !$payer->can_pay_with_balance) {
            throw new ResourceException('O cliente não pode realizar pagamentos com saldo.');
        }
        if ($this->gateway === self::GATEWAY_FATURA && !$payer->can_pay_with_boleto) {
            throw new ResourceException('O cliente não pode realizar pagamentos faturados.');
        }
        if ($this->gateway === self::GATEWAY_BANK_TRANSFER && !$payer->can_pay_with_bank) {
            throw new ResourceException('O cliente não pode realizar pagamentos com transferência.');
        }
        if ($this->gateway === self::GATEWAY_CASH && !$payer->can_pay_with_cash) {
            throw new ResourceException('O cliente não pode realizar pagamentos com dinheiro.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME_CC && !$payer->can_pay_with_cc) {
            throw new ResourceException('O cliente não pode realizar pagamentos com cartão de crédito.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME_CC_DIRECT && !$payer->can_pay_with_cc) {
            throw new ResourceException('O cliente não pode realizar pagamentos com cartão de crédito.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME_BOLETO && !$payer->can_pay_with_boleto) {
            throw new ResourceException('O cliente não pode realizar pagamentos com boleto.');
        }
        if ($this->gateway === self::GATEWAY_PAGARME_PIX) {
            if (!$payer->can_pay_with_pix) {
                throw new ResourceException('O cliente não pode realizar pagamentos com PIX.');
            }
            $add_minutes = config('rk-laravel.payment.pagarme.pix_expiration_add_minutes', 5 * 60);
            if (!$this->pix_expiration_date) {
                $this->pix_expiration_date = now()->addMinutes($add_minutes);
            }
            $this->async = true;
        }
        if ($this->gateway === self::GATEWAY_METHOD_IAP_APPLE) {
            if (!$this->iap_receipt_id) {
                throw new ResourceException('O código IAP Receipt ID é obrigatório.');
            }
            if (!$this->apple_transaction_id) { // || goole_transaction_id quando tive!!!
                throw new ResourceException('O código IAP Apple Transaction ID é obrigatório.');
            }
        }
        if ($this->gateway === self::GATEWAY_METHOD_IAP_GOOGLE) {
            if (!$this->iap_receipt_id) {
                throw new ResourceException('O código IAP Receipt ID (Google purchase_token) é obrigatório.');
            }
        }
        if (!in_array($this->gateway, self::GATEWAYS)) {
            throw new ResourceException('Tipo de pagamento inválido.');
        }

        /**
         * Só verifica o cartão caso seja um marketplace único
         * Se for múltiplo, o CC não é criado no gateway e não há como validar
         */
        if (Constants::isMarketplaceDisabled() || Constants::isMarketplaceCentralized()) {
            if ($this->gateway === self::GATEWAY_PAGARME_CC && !$this->creditCard) {
                throw new ResourceException('É necessário selecionar um cartão de crédito.');
            }
        }

        if (!$this->address && $this->isExternalGateway()) {
            $address = Address::whereRelatedType($this->payer_type)
                ->whereRelatedId($this->payer_id)
                ->first();
            if ($address) {
                $this->address_id = $address->id;
            } else {
                throw new ResourceException('É necessário que o cliente tenha ao menos um endereço cadastrado');
            }
        }

        return parent::validate($rules);
    }

    public function getExternalGatewayTransactionUrl():string
    {
        if(in_array($this->gateway, [
            self::GATEWAY_PAGARME_CC,
            self::GATEWAY_PAGARME_CC_DIRECT,
            self::GATEWAY_PAGARME_BOLETO,
            self::GATEWAY_PAGARME_PIX,
        ])){
            return 'https://pagar.me/'.$this->pgm_transaction_id;
        }
        return '';
    }

    public function isExternalGateway(): bool
    {
        return in_array($this->gateway, [
            self::GATEWAY_PAGARME_CC,
            self::GATEWAY_PAGARME_CC_DIRECT,
            self::GATEWAY_PAGARME_BOLETO,
            self::GATEWAY_PAGARME_PIX,
        ]);
    }

    public function purchaseable(): MorphTo
    {
        return $this->morphTo('purchaseable');
    }

    public function payer(): MorphTo
    {
        return $this->morphTo('payer');
    }

    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class, 'credit_card_id', 'id')->withTrashed();
    }

    public function address()
    {
        return $this->hasOne(Address::class, 'id', 'address_id')->withTrashed();
    }

    public function product()
    {
        return $this->hasOne(config('rk-laravel.product.model', Product::class), 'id', 'product_id')->withTrashed();
    }

    public function subscription()
    {
        return $this->hasOne(
            config('rk-laravel.subscription.model', Subscription::class),
            'id',
            'subscription_id'
        )->withTrashed();
    }

    public function company()
    {
        return $this->hasOne(config('rk-laravel.company.model', Company::class), 'id', 'company_id')->withTrashed();
    }

    public function paymentMethod()
    {
        return $this->hasOne(PaymentMethod::class, 'id', 'payment_method_id')->withTrashed();
    }

    public function bankTransfers()
    {
        return $this->hasMany(BankTransfer::class, 'payment_id', 'id')->withTrashed();
    }

    /**
     * @param $item_title
     * @param null $split_rules
     * @param array $data Dados adicionais necessário para alguns gateways
     * @return $this|Payment
     * @throws Exception
     * @throws GuzzleException
     * @throws EntryNotFoundException
     * @throws SMException
     */
    public function charge($item_title, $split_rules = null, $data = []): self
    {
        if ($this->isPaid()) {
            throw new ResourceException('Este pagamento já encontra-se pago');
        }

        switch ($this->gateway) {
            case self::GATEWAY_BANK_TRANSFER:
            case self::GATEWAY_CASH:
            case self::GATEWAY_MANUAL:
                $this->save();
                return $this;

            case self::GATEWAY_FATURA:
                // No modo fatura, não é criado um pagamento
                $this->changePurchaseableStatus(true);
                return $this;

            case self::GATEWAY_METHOD_IAP_APPLE:
                # TODO: Criar evento
                return IosPayment::create($this);

            case self::GATEWAY_METHOD_IAP_GOOGLE:
                # TODO: Criar evento
                return GooglePayment::create($this);

            case self::GATEWAY_PAGARME_CC:
            case self::GATEWAY_PAGARME_CC_DIRECT:
                $transaction = new PagarMeTransaction($this, $split_rules);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargeCC($data);

            case self::GATEWAY_PAGARME_BOLETO:
                $this->async = true;
                $transaction = new PagarMeTransaction($this, $split_rules);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargeBoleto($this->boleto_expiration_date, $this->boleto_instructions);

            case self::GATEWAY_PAGARME_PIX:
                $this->async = true;
                $transaction = new PagarMeTransaction($this, $split_rules);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargePix();

            case self::GATEWAY_PAGARME_LINK:
                $this->async = true;
                $transaction = new PagarMeTransaction($this, $split_rules);
                $transaction->addItem("#" . $this->purchaseable_id ?: $this->purchaseable_id, $item_title);
                return $transaction->chargeLink();

            case self::GATEWAY_BALANCE:
                if ($this->payer->getBalance() >= $this->value) {
                    $this->apply(self::STATUS_PAID);
                    $this->save();
                    return $this;
                } else {
                    throw new ResourceException('Saldo insuficiente');
                }
            default:
                throw new ResourceException('Gateway inválido');
        }
        return $this;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID && $this->paid_at;
    }

    public function changePurchaseableStatus($approved = true): bool
    {
        /*
         * Não verificar com $this->purchaseable pois ele vai chamar o relacionamento e disparar um erro caso o relacionamento não exista
         */
        if ($this->change_purchaseable_state && $this->purchaseable_type && $this->purchaseable_id) {
            $this->purchaseable->apply(
                $approved ? PurchaseableInterface::STATUS_CONFIRMED_PURCHASE : PurchaseableInterface::STATUS_BLOCKED_PURCHASE
            );
            $this->purchaseable->save();
        }
        return true;
    }

    public function syncWithGateway(): Payment
    {
        return PagarMeTransaction::sync($this);
    }

    protected function getGraph(): string
    {
        return 'payment'; // the SM config to use
    }
}
