<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Models\BankTransfer;

class BankTransferService
{
    public static function validate(BankTransfer $bankTransfer)
    {
        return $bankTransfer;
    }

    public static function updateBalance(BankTransfer $bankTransfer): BankTransfer
    {
        $transfered = $bankTransfer->transfered;
        if(property_exists($transfered,'balance') && method_exists($transfered,'getBalance')) {
            $transfered->balance = $transfered->getBalance();
            $transfered->save();
        }
        return $bankTransfer;
    }
}
