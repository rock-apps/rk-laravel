<?php

namespace Rockapps\RkLaravel\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Config;
use Rockapps\RkLaravel\Traits\Auditable;
use Rockapps\RkLaravel\Transformers\EmployeeTransformer;
use Watson\Validating\ValidatingTrait;


class Employee extends ModelBase
{
    use SoftDeletes;
    use Auditable;
    use ValidatingTrait;

    public $transformer = EmployeeTransformer::class;

    protected $guarded = [];

    protected $attributes = [
        'active' => true,
    ];

    protected $casts = [
        'company_id' => 'int',
        'user_id' => 'int',
        'active' => 'bool',
    ];

    protected $dates = [];

    protected $fillable = [
        'company_id',
        'user_id',
    ];

    protected $rules = [

        'company_id' => 'required|numeric|exists:companies,id',
        'user_id' => 'required|numeric|exists:users,id',

        'position' => 'nullable|string',
        'active' => 'required|boolean',
    ];

    public function company()
    {
        $model = config('rk-laravel.company.model', \Rockapps\RkLaravel\Models\Company::class);
        return $this->belongsTo($model, 'company_id', 'id');
    }

    public function user()
    {
        $model = config('rk-laravel.user.model', \Rockapps\RkLaravel\Models\User::class);
        return $this->belongsTo($model, 'user_id', 'id');
    }

    /**
     * Many-to-Many relations with Role.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany(Config::get('entrust.role'), Config::get('entrust.role_user_table'), Config::get('entrust.user_foreign_key'), Config::get('entrust.role_foreign_key'))
            ->where('company_id', $this->company_id);
    }

}
