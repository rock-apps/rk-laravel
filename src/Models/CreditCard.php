<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Exceptions\ResourceException;

class CreditCard extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    protected $casts = [
        'owner_id' => 'int',
        'valid' => 'bool',
        'default' => 'bool',
    ];

    protected $fillable = [
        'pgm_card_id',
        'holder_name',
        'expiration_date',
        'brand',
        'last_digits',
        'valid',
        'default',
        'owner_type',
        'owner_id',
    ];

    public static $rules = [
        'pgm_card_id' => 'required',
        'holder_name' => 'required',
        'expiration_date' => 'required',
        'brand' => 'required',
        'last_digits' => 'required',
        'default' => 'required',
        'owner_type' => 'required',
        'owner_id' => 'required',
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function (CreditCard $card) {
            $count = $card->owner->creditCards->count();
            if ($count === 0) {
                $card->default = true;
            }else if ($count === 4) {
                throw new ResourceException('Não é permitido ter mais do que 4 cartões cadastrados.');
            }
        });
    }

    public function setDefault()
    {
        $this->owner->creditCards()->update(['default' => false]);

        $this->default = true;
        return $this->saveOrException();
    }

    public function getRules()
    {
        return [
            'holder_name' => 'sometimes',
            'expiration_date' => 'sometimes',
            'brand' => 'sometimes',
            'last_digits' => 'sometimes',
        ];
    }

    public function owner()
    {
        return $this->morphTo('owner');
    }

}
