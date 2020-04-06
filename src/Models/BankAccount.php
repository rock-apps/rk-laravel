<?php

namespace Rockapps\RkLaravel\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;

class BankAccount extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    const TYPES = ['conta_corrente', 'conta_poupanca', 'conta_corrente_conjunta', 'conta_poupanca_conjunta'];

    public static $rules = [
        'pgm_bank_id' => 'required',
        'bank_code' => 'required',
        'agencia' => 'required',
//        'agencia_dv',
        'conta' => 'required',
//        'conta_dv',
        'document_number' => 'required',
        'legal_name' => 'required',
        'type' => 'required',
        'owner_type' => 'required',
        'owner_id' => 'required',
    ];
    protected $casts = [
        'owner_id' => 'int',
        'valid' => 'bool',
        'default' => 'bool',
    ];
    protected $fillable = [
        'pgm_bank_id',
        'bank_code',
        'agencia',
        'agencia_dv',
        'conta',
        'conta_dv',
        'document_number',
        'legal_name',
        'type',
        'owner_type',
        'owner_id',
    ];

    public function owner()
    {
        return $this->morphTo('owner');
    }

}
