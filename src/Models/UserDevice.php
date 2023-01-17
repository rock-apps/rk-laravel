<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Constants\Constants;

/**
 * Rockapps\RkLaravel\Models\UserDevice
 *
 * @property int $id
 * @property string $registration_id
 * @property int|null $user_id
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice query()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereRegistrationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereUserId($value)
 * @mixin \Eloquent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase filter($input = [], $filter = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase paginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase simplePaginateFilter($perPage = null, $columns = [], $pageName = 'page', $page = null)
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereBeginsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereEndsWith($column, $value, $boolean = 'and')
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\ModelBase whereLike($column, $value, $boolean = 'and')
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static bool|null forceDelete()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\UserDevice onlyTrashed()
 * @method static bool|null restore()
 * @method static \Illuminate\Database\Eloquent\Builder|\Rockapps\RkLaravel\Models\UserDevice whereDeletedAt($value)
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\UserDevice withTrashed()
 * @method static \Illuminate\Database\Query\Builder|\Rockapps\RkLaravel\Models\UserDevice withoutTrashed()
 * @property string|null $provider
 * @property int|null $is_admin
 * @property string|null $os
 * @property string|null $brand
 * @property string|null $manufacturer
 * @property string|null $model
 * @property string|null $release
 * @property string|null $version
 * @property-read \Rockapps\RkLaravel\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereBrand($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereIsAdmin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereManufacturer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereModel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereOs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereProvider($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereRelease($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserDevice whereVersion($value)
 */
class UserDevice extends ModelBase
{
    use SoftDeletes;

    protected $casts = [
        ###### REPLACE-CASTS-START ######
		'id' => 'int',
		'is_admin' => 'bool',
		'user_id' => 'int',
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
		'brand',
		'is_admin',
		'manufacturer',
		'model',
		'os',
		'provider',
		'registration_id',
		'release',
		'user_id',
		'version',
		###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
		'brand' => 'nullable|max:191',
		'is_admin' => 'nullable|bool',
		'manufacturer' => 'nullable|max:191',
		'model' => 'nullable|max:191',
		'os' => 'nullable|max:191',
		'provider' => 'nullable|max:191',
		'registration_id' => 'required',
		'release' => 'nullable|max:191',
		'user_id' => 'required|numeric',
		'version' => 'nullable|max:191',
		###### REPLACE-RULES-END ######
    ];

    protected $guarded = [];

    public function validate(array $rules = array()): bool
    {
        if(Str::contains($this->registration_id,'ExponentPushToken')){
            $this->provider = 'expo';
        }
        return parent::validate($rules);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function delete()
    {
        if($this->user && $this->user->hasRole(Constants::ROLE_ADMIN)) {
            return false;
        }
        return parent::delete();
    }
}
