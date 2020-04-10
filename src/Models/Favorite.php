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
 */
class Favorite extends ModelBase
{
    // Disable Laravel's mass assignment protection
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
