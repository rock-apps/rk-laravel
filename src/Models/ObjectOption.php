<?php

namespace Rockapps\RkLaravel\Models;


use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\ObjectOptionFilter;
use Rockapps\RkLaravel\Transformers\ObjectOptionTransformer;


/**
 * App\Models\ObjectOption
 *
 * @property int $id
 * @property string $object_type
 * @property string $object_name
 * @property mixed $object_id
 * @property int $config_option_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption newQuery()
 * @method static Builder|ObjectOption onlyTrashed()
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
 * @method static Builder|ObjectOption withTrashed()
 * @method static Builder|ObjectOption withoutTrashed()
 * @mixin Eloquent
 * @property-read Model|Eloquent $object
 * @property-read ConfigOption|null $configOption
 * @property string $option_name
 * @method static \Illuminate\Database\Eloquent\Builder|ObjectOption whereOptionName($value)
 */
class ObjectOption extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use Auditable;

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
        'option_name',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'config_option_id' => 'required|numeric',
		'object_id' => 'required|numeric',
		'object_type' => 'required',
		'option_name' => 'required|string',
		###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
//        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar Opções do Objeto.',
        'error.not_found' => 'Opções do Objeto não encontrado.',
    ];

    public function object(): MorphTo
    {
        return $this->morphTo('object');
    }

    public function configOption(): HasOne
    {
        return $this->hasOne(ConfigOption::class, 'id', 'config_option_id');
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(ObjectOptionFilter::class);
    }
}
