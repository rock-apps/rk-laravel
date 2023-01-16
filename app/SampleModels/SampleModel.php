<?php

namespace App\SampleModels;

use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\Traits\HasObjectConfigOptions;


class SampleModel extends ModelBase
{
    use HasObjectConfigOptions;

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
