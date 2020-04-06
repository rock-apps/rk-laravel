<?php

namespace Rockapps\RkLaravel\Models;

use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class Parameter extends ModelBase
{
    use SoftDeletes;

    const TYPE_FLOAT = 'FLOAT';
    const TYPE_BOOL = 'BOOL';
    const TYPE_STRING = 'STRING';
    const TYPE_INT = 'INT';
    const TYPE_CURRENCY = 'CURRENCY';

    protected $casts = [
        'value_int' => 'int',
        'value_currency' => 'decimal:2',
        'value_float' => 'float',
        'value_bool' => 'bool',
        'readonly' => 'bool',
        'hidden' => 'bool',
        'archived' => 'bool'
    ];

    protected $fillable = [
        'key',
        'group',
        'type',
        'description',
        'value',
        'value_float',
        'value_bool',
        'value_int',
        'value_currency',
        'readonly',
        'hidden',
        'archived'
    ];

    public static function boot()
    {
        parent::boot();
        self::saving(function (Parameter $parameter) {
            cache()->forget('parameters.key.' . $parameter->key);
            cache()->forget('parameters.all');
        });
    }

    /**
     * @param $key
     * @return Builder|Model|object|null|Parameter
     * @throws Exception
     */
    public static function getByKey($key)
    {
        $parameter = cache()->remember('parameters.key.' . $key, config('rk-laravel.cache.parameters.ttl', 60), function () use ($key) {
            return Parameter::query()
                ->where('key', $key)
                ->first();
        });

        if (!$parameter) {
            throw new ResourceException('Parâmetro não encontrado: ' . $key);
        }
        return $parameter;
    }
}
