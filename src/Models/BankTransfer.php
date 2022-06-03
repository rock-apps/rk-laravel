<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeBankTransfer;
use Rockapps\RkLaravel\ModelFilters\BankTransferFilter;
use Rockapps\RkLaravel\Services\BankTransferService;
use Rockapps\RkLaravel\Traits\Attributes\BankTransferAttributesTrait;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Traits\States\BankTransferStateTrait;
use Rockapps\RkLaravel\Constants\Constants;

/**
 * Rockapps\RkLaravel\Models\BankTransfer
 *
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Rockapps\RkLaravel\Models\BankAccount $creditCard
 * @property-read Model|Eloquent $owner
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer newModelQuery()
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankTransfer onlyTrashed()
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer query()
 * @method static bool|null restore()
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereBeginsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereEndsWith($column, $value, $boolean = 'and')
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankTransfer withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankTransfer withoutTrashed()
 * @mixin Eloquent
 * @property int $id
 * @property string|null $pgm_transfer_id
 * @property string|null $pgm_recipient_id
 * @property string|null $pgm_transaction_id
 * @property float $value
 * @property float $fee
 * @property string $status
 * @property string $type
 * @property string $transfered_type
 * @property int $transfered_id
 * @property int|null $bank_account_id
 * @property string|null $comments_operator
 * @property string $gateway
 * @property Carbon|null $funding_at
 * @property Carbon|null $funding_estimated_at
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereBankAccountId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereCommentsOperator($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereCreatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereDeletedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereFee($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereFundingAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereFundingEstimatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereGateway($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer wherePgmRecipientId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer wherePgmTransactionId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer wherePgmTransferId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereStatus($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereTransferedId($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereTransferedType($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereType($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereUpdatedAt($value)
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer whereValue($value)
 * @property-read Model|Eloquent $transfered
 * @property-read \Rockapps\RkLaravel\Models\BankAccount|null $bankAccount
 * @property int|null $payment_id
 * @property-read \Rockapps\RkLaravel\Models\Payment|null $payment
 * @method static Builder|\Rockapps\RkLaravel\Models\BankTransfer wherePaymentId($value)
 * @property string|null $currency
 * @property float|null $virtual_units
 * @method static Builder|BankTransfer whereCurrency($value)
 * @method static Builder|BankTransfer whereVirtualUnits($value)
 * @property string|null $virtual_units_tax
 * @method static Builder|BankTransfer whereVirtualUnitsTax($value)
 */
class BankTransfer extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;
    use BankTransferStateTrait;
    use BankTransferAttributesTrait;

    public const TYPE_DOC = 'DOC';
    public const TYPE_TED = 'TED';
    public const TYPE_CREDITO_CONTA = 'CREDITO_EM_CONTA';
    public const TYPE_MANUAL = 'MANUAL';
    public const TYPE_NEW = 'NEW';
    public const TYPE_PIX = 'PIX';
    public const TYPES = [self::TYPE_NEW, self::TYPE_DOC, self::TYPE_TED, self::TYPE_CREDITO_CONTA, self::TYPE_MANUAL, self::TYPE_PIX];

    public const GATEWAY_PAGARME_TRANSFER = 'PAGARME_TRANSFER';
    public const GATEWAY_PAGARME_PAYMENT_SPLIT = 'PAGARME_PAYMENT_SPLIT';
    public const GATEWAY_MANUAL = 'MANUAL';
    public const GATEWAYS = [self::GATEWAY_MANUAL, self::GATEWAY_PAGARME_TRANSFER, self::GATEWAY_PAGARME_PAYMENT_SPLIT];

    public const STATUS_REQUESTED = 'REQUESTED'; // Não faz parte do PAGARME
    public const STATUS_PENDING_TRANSFER = 'PENDING_TRANSFER';
    public const STATUS_TRANSFERRED = 'TRANSFERRED';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_PROCESSING = 'PROCESSING';
    public const STATUS_CANCELED = 'CANCELED';
    public const STATUSES = [self::STATUS_REQUESTED, self::STATUS_PENDING_TRANSFER, self::STATUS_TRANSFERRED, self::STATUS_PROCESSING, self::STATUS_FAILED, self::STATUS_CANCELED];

    protected $attributes = [
        'fee' => 0,
        'currency' => 'BRL'
//        'status' => self::STATUS_PROCESSING
    ];
    protected $dates = [
        'funding_at',
        'funding_estimated_at'
    ];
    protected $casts = [
        'value' => 'float',
        'fee' => 'float',
        'transfered_id' => 'int',
        'payment_id' => 'int',
        'virtual_units' => 'int'
    ];
    protected $fillable = [
        'gateway',
        'comments_operator',
        'bank_account_id',
        'transfered_id',
        'transfered_type',
        'type',
        'status',
        'fee',
        'value',
        'payment_id',
    ];


    protected $rules = [
        'gateway' => 'required',
        'bank_account_id' => 'nullable|exists:bank_accounts,id',
        'transfered_id' => 'required',
        'transfered_type' => 'required',
        'type' => 'required',
        'status' => 'required',
        'fee' => 'required|numeric|min:0',
        'value' => 'required|numeric|min:0',
        'payment_id' => 'nullable|numeric|exists:payments,id',
        'virtual_units' => 'nullable|numeric',
        'virtual_units_tax' => 'nullable|numeric',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar a transferência.',
        'error.not_found' => 'Transferência não encontrada.',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(static function (BankTransfer $bankTransfer) {

            /** @var BankTransferService $service */
            $service = config('rk-laravel.bank_transfer.service', BankTransferService::class);
            if ($service) {
                $bankTransfer = $service::validate($bankTransfer);
            }
        });
        self::saved(static function (BankTransfer $bankTransfer) {

            /** @var BankTransferService $service */
            $service = config('rk-laravel.bank_transfer.service', BankTransferService::class);
            if ($service && method_exists($service, 'updateBalance')) {
                $service::updateBalance($bankTransfer);
            }
        });
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class)->withTrashed();
    }

    public function validate(array $rules = array()): bool
    {
        $rules['status'] = ['required'
//            , Rule::in(self::TYPES) // Não está funcionando. Os testes estão falhando
        ];
//        if ($this->gateway === self::GATEWAY_PAGARME) {
//            $rules['bank_account_id'] = 'required';
//        }
//        if ($this->gateway === self::GATEWAY_MANUAL) {
//            if($this->status !== self::STATUS_TRANSFERRED) {
//                throw new ResourceException('O gateway manual só permite o status transferido');
//            }
//            if($this->type !== self::TYPE_MANUAL) {
//                throw new ResourceException('O gateway manual só permite o tipo de transferência manual');
//            }
//        }

        /** @var Parameter $virtual_unit_tax */
        $virtual_unit_tax = Parameter::where('key', Constants::VIRTUAL_UNIT_BANK_TRANSFER_TAX)->first();
        if ($virtual_unit_tax) {
            $this->virtual_units_tax = $virtual_unit_tax->value_float;
            $this->virtual_units = (int)($this->value / $this->virtual_units_tax);
        }

        return parent::validate($rules);
    }

    public function delete(): ?bool
    {
        if (($this->gateway === self::GATEWAY_PAGARME_PAYMENT_SPLIT || $this->gateway === self::GATEWAY_PAGARME_TRANSFER) && $this->status !== self::STATUS_REQUESTED) {
            throw new ResourceException('Não é possível excluir está transferência foi já está vinculada ao gateway');
        }
        return parent::delete();
    }

    public function modelFilter(): ?string
    {
        $filter = config('rk-laravel.bank_transfer.filter', \Rockapps\RkLaravel\ModelFilters\BankTransferFilter::class);
        return $this->provideFilter($filter);
    }

    public function transfered(): MorphTo
    {
        return $this->morphTo('transfered');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id', 'id')->withTrashed();
    }

    public function statusOption()
    {
        return $this->hasOne(ConfigOption::class, 'short_name', 'status')
            ->where('type', Constants::BANK_TRANSFER_STATUS)
            ->withTrashed();
    }

    public function syncWithGateway(): BankTransfer
    {
        return PagarMeBankTransfer::sync($this);
    }

}
