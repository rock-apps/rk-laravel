<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Rockapps\RkLaravel\ModelFilters\LogRequestFilter;
use Rockapps\RkLaravel\Services\LogRequestService;
use Rockapps\RkLaravel\Transformers\LogRequestTransformer;

/**
 * Rockapps\RkLaravel\Models\LogRequest
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $level
 * @property int|null $port
 * @property string|null $url
 * @property string|null $method
 * @property array|null $headers
 * @property string|null $querystring
 * @property array|null $body
 * @property int|null $response_code
 * @property array|null $response_body
 * @property float|null $duration
 * @property array|null $extra
 * @property string|null $curl
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Rockapps\RkLaravel\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereCurl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereDuration($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereExtra($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereHeaders($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest wherePort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereQuerystring($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereResponseBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereResponseCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereUserId($value)
 * @mixin \Eloquent
 * @property float|null $request_size
 * @property float|null $response_size
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereRequestSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|LogRequest whereResponseSize($value)
 */
class LogRequest extends ModelBase
{
    use Filterable;

    public $transformer = LogRequestTransformer::class;

//    protected $table = 'log_requests';

    protected $casts = [
        'user_id' => 'int',
        'port' => 'int',
        'headers' => 'array',
        'body' => 'array',
        'response_code' => 'int',
        'response_body' => 'array',
        'duration' => 'float',
        'extra' => 'array',
        'request_size' => 'float',
        'response_size' => 'float',
    ];

    protected $attributes = [
        'level' => 'DEBUG'
    ];

    protected $fillable = [
        'user_id',
        'level',
        'port',
        'url',
        'method',
        'headers',
        'querystring',
        'body',
        'response_code',
        'response_body',
        'request_size',
        'response_size',
        'duration',
        'extra',
        'curl',
    ];

    protected $rules = [
        'level' => 'required',
        'port' => 'required|numeric',
        'method' => 'required|string',
        'headers' => 'nullable',
        'querystring' => 'nullable|string',
        'body' => 'nullable',
        'response_code' => 'nullable|numeric',
        'response_body' => 'nullable',
        'duration' => 'nullable|numeric',
        'url' => 'string|url|required',
        'user_id' => 'nullable|exists:users,id',
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar log request.',
        'error.not_found' => 'Log Request não encontrado.',
    ];

    public static function boot()
    {
        parent::boot();
        self::saving(function (LogRequest $logRequest) {
            /** @var $service LogRequestService */
            $service = config('rk-laravel.log_request.service', LogRequestService::class);
            $logRequest->curl = $service::curl();
        });
    }

    public function user()
    {
        return $this->belongsTo(config('rk-laravel.user.model', \Rockapps\RkLaravel\Models\User::class), 'user_id');
    }

    public function modelFilter()
    {
        return $this->provideFilter(LogRequestFilter::class);
    }
}
