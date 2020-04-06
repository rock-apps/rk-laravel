<?php

namespace Rockapps\RkLaravel\Tests\Models;

use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Traits\HasAddress;
use Rockapps\RkLaravel\Traits\Payer;

class Customer extends User implements PayerInterface
{
    use Payer, HasAddress;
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
