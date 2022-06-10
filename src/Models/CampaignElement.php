<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rockapps\RkLaravel\ModelFilters\CampaignElementFilter;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Transformers\CampaignElementTransformer;


/**
 * Rockapps\RkLaravel\Models\CampaignElement
 *
 * @property int $id
 * @property int $campaign_id
 * @property string $element_type
 * @property int $element_id
 * @property int $priority
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\OwenIt\Auditing\Models\Audit[] $audits
 * @property-read int|null $audits_count
 * @property-read \Rockapps\RkLaravel\Models\Campaign $campaign
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $element
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement newQuery()
 * @method static \Illuminate\Database\Query\Builder|CampaignElement onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement query()
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereCampaignId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereElementId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereElementType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereLike($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Query\Builder|CampaignElement withTrashed()
 * @method static \Illuminate\Database\Query\Builder|CampaignElement withoutTrashed()
 * @mixin \Eloquent
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder|CampaignElement whereDeletedAt($value)
 */
class CampaignElement extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable;

    public string $transformer = CampaignElementTransformer::class;

    protected $table = 'campaign_elements';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'active' => 'bool',
		'campaign_id' => 'int',
		'element_id' => 'int',
		'id' => 'int',
		'priority' => 'int',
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
		'active',
		'campaign_id',
		'element_id',
		'element_type',
		'priority',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'active' => 'required|bool',
		'campaign_id' => 'required|numeric',
		'element_id' => 'required|numeric',
		'element_type' => 'required',
		'priority' => 'required|numeric',
		###### REPLACE-RULES-END ######
        'campaign_id' => 'required|exists:campaigns,id',
    ];

    protected $guarded = [];

    protected $attributes = [
        'active' => true,
    ];

    protected $validationMessages = [
        'error.save' => 'Erro ao salvar o elemento da campanha.',
        'error.not_found' => 'Elemento da campanha não encontrado.',
    ];


    public function element()
    {
        return $this->morphTo('element');
    }

    public function campaign()
    {
        return $this->belongsTo(config('rk-laravel.campaign.model.model', \Rockapps\RkLaravel\Models\Campaign::class), 'campaign_id');
    }

    public function modelFilter()
    {
        return $this->provideFilter(config('rk-laravel.campaign_element.filter', CampaignElementFilter::class));
    }
}
