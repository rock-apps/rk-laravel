<?php

namespace Rockapps\RkLaravel\Models;


use EloquentFilter\Filterable;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\ObjectOptionFilter;
use Rockapps\RkLaravel\Transformers\ObjectOptionTransformer;


/**
 * App\Models\ObjectOption
 *
 * @property int $id
 * @property string $object_type
 * @property mixed $object_id
 * @property int $config_option_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption newQuery()
 * @method static \Illuminate\Database\Query\Builder|ObjectOption onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption query()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereConfigOptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereObjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|ObjectOption withTrashed()
 * @method static \Illuminate\Database\Query\Builder|ObjectOption withoutTrashed()
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $object
 * @property-read ConfigOption|null $configOption
 */
class ObjectOption extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use Auditable;
    use Filterable;

    public string $transformer = ObjectOptionTransformer::class;

    protected $table = 'object_options';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'config_option_id' => 'int',
		'id' => 'int',
		'object_id' => 'int',
		###### REPLACE-CASTS-END ######
//        'object_id' => 'decimal:2',
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'config_option_id',
		'object_id',
		'object_type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'config_option_id' => 'required|numeric',
		'object_id' => 'required|numeric',
		'object_type' => 'required',
		###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
//        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Opções do Objeto.',
        'error.not_found' => 'Opções do Objeto não encontrado.',
    ];

    public function object(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo('object');
    }

    public function configOption(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ConfigOption::class, 'id', 'config_option_id');
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(ObjectOptionFilter::class);
    }
}
