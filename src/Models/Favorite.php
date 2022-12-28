<?php

namespace Rockapps\RkLaravel\Models;


/**
 * Rockapps\RkLaravel\Models\Favorite
 *
 * @property int $id
 * @property string $favoriter_type
 * @property int $favoriter_id
 * @property string $favoritable_type
 * @property int $favoritable_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $favoritable
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $favoriter
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite query()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereFavoritableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereFavoritableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereFavoriterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereFavoriterType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\Favorite whereUpdatedAt($value)
 * @mixin \Eloquent
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 */
class Favorite extends ModelBase
{

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'favoritable_id' => 'int',
		'favoriter_id' => 'int',
		'id' => 'int',
		###### REPLACE-CASTS-END ######
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
		'created_at',
		'updated_at',
		###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
		'favoritable_id',
		'favoritable_type',
		'favoriter_id',
		'favoriter_type',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'favoritable_id' => 'required|numeric',
		'favoritable_type' => 'required|max:191',
		'favoriter_id' => 'required|numeric',
		'favoriter_type' => 'required|max:191',
		###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    public function favoriter()
    {
        return $this->morphTo('favoriter');
    }

    public function favoritable()
    {
        return $this->morphTo('favoritable');
    }

}
