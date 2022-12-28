<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Rockapps\RkLaravel\ModelFilters\AuditFilter;
use Rockapps\RkLaravel\Transformers\AuditTransformer;


/**
 * Rockapps\RkLaravel\Models\Audit
 *
 * @property int $id
 * @property string|null $user_type
 * @property int|null $user_id
 * @property string $event
 * @property string $auditable_type
 * @property int $auditable_id
 * @property array|null $old_values
 * @property array|null $new_values
 * @property string|null $url
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $tags
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $auditable
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $object
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $user
 * @method static \Illuminate\Database\Eloquent\Builder|Audit filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit query()
 * @method static \Illuminate\Database\Eloquent\Builder|Audit simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereAuditableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereAuditableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereNewValues($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereOldValues($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereTags($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Audit whereUserType($value)
 * @mixin \Eloquent
 */
class Audit extends \OwenIt\Auditing\Models\Audit
{
    use Filterable;

    public string $transformer = AuditTransformer::class;

    protected $table = 'audits';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'auditable_id' => 'int',
		'id' => 'int',
		'user_id' => 'int',
		###### REPLACE-CASTS-END ######
        'old_values'   => 'json',
        'new_values'   => 'json',
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'auditable_id',
		'auditable_type',
		'event',
		'ip_address',
		'new_values',
		'old_values',
		'tags',
		'url',
		'user_agent',
		'user_id',
		'user_type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected array $rules = [
        ###### REPLACE-RULES-START ######
		'auditable_id' => 'required|numeric',
		'auditable_type' => 'required|max:191',
		'event' => 'required|max:191',
		'ip_address' => 'nullable|max:45',
		'new_values' => 'nullable',
		'old_values' => 'nullable',
		'tags' => 'nullable|max:191',
		'url' => 'nullable',
		'user_agent' => 'nullable|max:1023',
		'user_id' => 'nullable|numeric',
		'user_type' => 'nullable|max:191',
		###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    protected $attributes = [
//        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Audit.',
        'error.not_found' => 'Audit não encontrado.',
    ];

    public function object()
    {
        return $this->morphTo('object');
    }

    public function modelFilter()
    {
        return $this->provideFilter(AuditFilter::class);
    }
}
