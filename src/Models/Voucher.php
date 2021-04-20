<?php

namespace Rockapps\RkLaravel\Models;

use Rockapps\RkLaravel\ModelFilters\VoucherFilter;
use Rockapps\RkLaravel\Transformers\VoucherTransformer;
use BeyondCode\Vouchers\VoucherGenerator;
use Carbon\Carbon;
use EloquentFilter\Filterable;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;


/**
 * Rockapps\RkLaravel\Models\Voucher
 *
 * @property int $id
 * @property string $code
 * @property string $model_type
 * @property int $model_id
 * @property \Illuminate\Support\Collection|null $data
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $model
 * @property-read \Illuminate\Database\Eloquent\Collection|\Rockapps\RkLaravel\Models\User[] $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher query()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereModelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereModelType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Voucher whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Voucher extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use Filterable;
    use Auditable;

    public $transformer = VoucherTransformer::class;

    protected $fillable = [
        'model_id',
        'model_type',
        'code',
        'data',
        'expires_at'
    ];
    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'expires_at'
    ];
    protected $casts = [
        'data' => 'collection'
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->table = config('vouchers.table', 'vouchers');
    }

    public function modelFilter()
    {
        return $this->provideFilter(VoucherFilter::class);
    }

    public static function check(string $code)
    {
        $voucher = \BeyondCode\Vouchers\Models\Voucher::whereCode($code)->first();

        if ($voucher === null) {
            throw new ResourceException('Código inválido.');

        }
        if ($voucher->isExpired()) {
            throw new ResourceException('Este código já expirou.');

        }

        return $voucher;
    }

    public function validate(array $rules = array())
    {
        #TODO: validar se o usuário pode equipar esse item nos archievement
        if (!$this->code) {
            $this->code = (new VoucherGenerator())->generate();
        }
        return parent::validate($rules);
    }

    /**
     * Get the users who redeemed this voucher.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany(config('vouchers.user_model'), config('vouchers.relation_table'))->withPivot('redeemed_at');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function model()
    {
        return $this->morphTo();
    }

    /**
     * Check if code is expired.
     *
     * @return bool
     */
    public function isExpired()
    {
        return $this->expires_at ? Carbon::now()->gte($this->expires_at) : false;
    }

}
