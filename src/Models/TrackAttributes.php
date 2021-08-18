<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use Rockapps\RkLaravel\ModelFilters\TrackAttributesFilter;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Transformers\TrackAttributesTransformer;

/**
 * Rockapps\RkLaravel\Models\TrackAttributes
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $owner
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod newQuery()
 * @method static \Illuminate\Database\Query\Builder|PaymentMethod onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Query\Builder|PaymentMethod withTrashed()
 * @method static \Illuminate\Database\Query\Builder|PaymentMethod withoutTrashed()
 * @mixin \Eloquent
 * @property int $id
 * @property string $owner_type
 * @property int $owner_id
 * @property string $gateway
 * @property string $method
 * @property string|null $gateway_key
 * @property string|null $gateway_secret
 * @property int|null $bank_account_id
 * @property bool $active
 * @property string|null $image
 * @property string|null $title
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereGateway($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereGatewayKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereGatewaySecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereOwnerType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereUpdatedAt($value)
 * @property bool $gateway_sandbox
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereGatewaySandbox($value)
 * @property-read \Rockapps\RkLaravel\Models\BankAccount|null $bankAccount
 * @property int $company_id
 * @property-read \Rockapps\RkLaravel\Models\Company $company
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentMethod whereCompanyId($value)
 * @property string|null $object_type
 * @property int|null $object_id
 * @property string $field
 * @property string $cast
 * @property string $value
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $object
 * @method static \Illuminate\Database\Eloquent\Builder|TrackAttributes whereCast($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrackAttributes whereField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrackAttributes whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrackAttributes whereObjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TrackAttributes whereValue($value)
 */
class TrackAttributes extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    const CAST_INT = 'INT';
    const CAST_FLOAT = 'FLOAT';
    const CAST_STRING = 'STRING';
    const CAST_BOOL = 'BOOL';

    const CASTS = [
        self::CAST_BOOL,
        self::CAST_FLOAT,
        self::CAST_INT,
        self::CAST_STRING,
    ];

    public $transformer = TrackAttributesTransformer::class;

    protected $attributes = [
//        'active' => false,
    ];

    protected $casts = [
        'object_type' => 'string',
        'object_id' => 'int',
        'owner_type' => 'string',
        'owner_id' => 'int',
        'field' => 'string',
        'cast' => 'string',
        'value' => 'string',
    ];

    protected $fillable = [
        'object_type',
        'object_id',
        'owner_type',
        'owner_id',
        'field',
        'cast',
        'value',
    ];

    protected $rules = [
        'object_type' => 'nullable',
        'object_id' => 'nullable',
        'owner_type' => 'nullable',
        'owner_id' => 'nullable',
        'field' => 'required',
        'cast' => 'required',
        'value' => 'required',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar atributo.',
        'error.not_found' => 'Atributo não encontrado.',
        'field.required' => 'O campo (coluna) é obrigatório.',
        'cast.required' => 'A conversão (cast) é obrigatório.',
        'value.required' => 'O valor é obrigatório.',
    ];

    public function validate(array $rules = array())
    {
        $rules['cast'] = ['required', Rule::in(self::CASTS)];

        return parent::validate($rules);
    }

    public function modelFilter()
    {
        return $this->provideFilter(TrackAttributesFilter::class);
    }

    public function object()
    {
        return $this->morphTo('object');
    }

    public function owner()
    {
        return $this->morphTo('owner');
    }
}
