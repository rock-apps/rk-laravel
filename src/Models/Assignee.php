<?php

namespace Rockapps\RkLaravel\Models;

use Eloquent;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\ModelFilters\AssigneeFilter;
use Rockapps\RkLaravel\Transformers\AssigneeTransformer;


/**
 * Rockapps\RkLaravel\Models\Assignee
 *
 * @property int $id
 * @property string $assignee_type
 * @property int $assignee_id
 * @property string $object_type
 * @property int $object_id
 * @property bool $can_read
 * @property bool $can_write
 * @property Carbon|null $deleted_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Model|Eloquent $assignee
 * @property-read Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read Model|Eloquent $object
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee newQuery()
 * @method static Builder|Assignee onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee query()
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereAssigneeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereAssigneeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereCanRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereCanWrite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereObjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereObjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Assignee whereUpdatedAt($value)
 * @method static Builder|Assignee withTrashed()
 * @method static Builder|Assignee withoutTrashed()
 * @mixin Eloquent
 */
class Assignee extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    public string $transformer = AssigneeTransformer::class;

    protected $table = 'assignees';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'assignee_id' => 'int',
		'can_read' => 'bool',
		'can_write' => 'bool',
		'id' => 'int',
		'object_id' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'deleted_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'assignee_id',
		'assignee_type',
		'can_read',
		'can_write',
		'object_id',
		'object_type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'assignee_id' => 'required|numeric',
		'assignee_type' => 'required|max:191',
		'can_read' => 'required|bool',
		'can_write' => 'required|bool',
		'object_id' => 'required|numeric',
		'object_type' => 'required|max:191',
		###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    protected $attributes = [
        'can_read' => true,
        'can_write' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar permissão.',
        'error.not_found' => 'Permissão não encontrada.',
    ];

    public function validate(array $rules = array()):bool
    {
        if($this->can_write) $this->can_read = true;
        return parent::validate($rules);
    }

    public function object(): MorphTo
    {
        return $this->morphTo('object');
    }

    public function assignee(): MorphTo
    {
        return $this->morphTo('assignee');
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(AssigneeFilter::class);
    }
}
