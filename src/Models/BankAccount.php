<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeRecipient;
use Rockapps\RkLaravel\Interfaces\BankRecipientInterface;
use Rockapps\RkLaravel\ModelFilters\BankAccountFilter;
use Rockapps\RkLaravel\Traits\Auditable;

/**
 * Rockapps\RkLaravel\Models\BankAccount
 *
 * @property int $id
 * @property string $pgm_bank_id
 * @property string $bank_code
 * @property string $agencia
 * @property string|null $agencia_dv
 * @property string $conta
 * @property string|null $conta_dv
 * @property string $document_number
 * @property string $legal_name
 * @property string $type
 * @property bool $charge_transfer_fees
 * @property string|null $transfer_interval
 * @property string|null $transfer_day
 * @property int|null $transfer_enabled
 * @property string|null $anticipatable_volume_percentage
 * @property string|null $automatic_anticipation_enabled
 * @property string|null $automatic_anticipation_type
 * @property string|null $automatic_anticipation_days
 * @property string|null $automatic_anticipation_1025_delay
 * @property string $owner_type
 * @property int $owner_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $owner
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount filter($input = [], $filter = null)
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount newQuery()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankAccount onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount query()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAgencia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAgenciaDv($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAnticipatableVolumePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAutomaticAnticipation1025Delay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAutomaticAnticipationDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAutomaticAnticipationEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereAutomaticAnticipationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereBankCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereChargeTransferFees($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereConta($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereContaDv($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereDocumentNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereLegalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount wherePgmBankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount wherePgmRecipientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereTransferDay($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereTransferEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereTransferInterval($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\BankAccount whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankAccount withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\BankAccount withoutTrashed()
 * @mixin \Eloquent
 * @property string|null $pix_key
 * @property string|null $gateway
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount wherePixKey($value)
 */
class BankAccount extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    const GATEWAY_PGM = 'PGM';
    const GATEWAY_MANUAL = 'MANUAL';

    const TYPE_PIX = 'pix';
    const TYPE_CONTA_CORRENTE = 'conta_corrente';
    const TYPE_CONTA_POUPANCA = 'conta_poupanca';
    const TYPE_CONTA_CORRENTE_CONJUNTA = 'conta_corrente_conjunta';
    const TYPE_CONTA_POUPANCA_CONJUNTA = 'conta_poupanca_conjunta';

    const TYPES = [
        self::TYPE_PIX,
        self::TYPE_CONTA_CORRENTE,
        self::TYPE_CONTA_POUPANCA,
        self::TYPE_CONTA_CORRENTE_CONJUNTA,
        self::TYPE_CONTA_POUPANCA_CONJUNTA
    ];

    protected $attributes = [
        'gateway' => self::GATEWAY_PGM
    ];

    protected $casts = [
        'owner_id' => 'int',
        'valid' => 'bool',
        'default' => 'bool',
        'charge_transfer_fees' => 'bool',
    ];

    protected $fillable = [
        'gateway',
        'pgm_bank_id',
        'bank_code',
        'agencia',
        'agencia_dv',
        'conta',
        'conta_dv',
        'document_number',
        'legal_name',
        'type',
        'owner_type',
        'owner_id',
        'pix_key',
    ];

    protected $rules = [
//        'pgm_bank_id' => 'required',
//        'bank_code' => 'required',
//        'agencia' => 'required',
//        'conta' => 'required',
//        'document_number' => 'required',
//        'legal_name' => 'required',
        'type' => 'required',
        'owner_type' => 'required',
        'owner_id' => 'required',
        'gateway' => 'required',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar conta bancária.',
        'error.not_found' => 'Conta Bancária não encontrada.',
        'type.required' => 'O tipo de conta é obrigatório.',
    ];

    public function syncWithBankRecipient()
    {
        if (!$this->id) throw new ResourceException('A conta precisa ser criada antes de vincular no recipient');
        return PagarMeRecipient::save($this,
            $this->owner,
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_enabled'),
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_interval'),
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_day')
        );
    }

    public function validate(array $rules = array())
    {
        $rules['type'] = ['required', Rule::in(self::TYPES)];
        $rules['gateway'] = ['required'];
        if (!$this->gateway) {
            $this->gateway = config('rk-laravel.bank_transfer.bank_account_default_gateway', self::GATEWAY_PGM);
        }

        if (in_array($this->type, [
            self::TYPE_CONTA_CORRENTE,
            self::TYPE_CONTA_POUPANCA,
            self::TYPE_CONTA_CORRENTE_CONJUNTA,
            self::TYPE_CONTA_POUPANCA_CONJUNTA
        ])) {
            $rules['pgm_bank_id'] = ['required'];
            $rules['bank_code'] = ['required'];
            $rules['agencia'] = ['required'];
            $rules['conta'] = ['required'];
            $rules['document_number'] = ['required'];
            $rules['legal_name'] = ['required'];
        } else if ($this->type === self::TYPE_PIX) {
            $rules['pix_key'] = ['required'];
        }

        return parent::validate($rules); // TODO: Change the autogenerated stub
    }

    public function modelFilter()
    {
        return $this->provideFilter(BankAccountFilter::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo|BankRecipientInterface
     */
    public function owner()
    {
        return $this->morphTo('owner');
    }

}
