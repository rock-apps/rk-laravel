<?php

namespace App\SampleModels;

use Rockapps\RkLaravel\Models\ModelBase;


class SampleModel extends ModelBase
{
    protected $fillable = ['a', 'b', 'c', 'd', 'e'];

    /**
     * O teste está no model base test unit
     * @var array|\string[][]
     */
    protected array $fillable_by_role = [
        'userA' => ['b', 'c'],
        'customerA' => ['c', 'd'],
    ];
}
