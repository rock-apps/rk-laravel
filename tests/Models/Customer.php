<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Interfaces\PayableInterface;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\Payable;

class Customer extends User implements PayableInterface
{
    use Payable;
    protected $table = 'users';
    // Disable Laravel's mass assignment protection
    protected $guarded = [];

    public static function boot()
    {
        parent::boot();
        self::saved(function (Customer $customer) {
            // Não integrar aqui pois o usuário poderá ser criado sem as propriedades necessárias para criar no PagarMe
//            PagarMeCustomer::save($customer);
        });
    }

}
