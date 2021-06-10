<?php

namespace Rockapps\RkLaravel\Services;

use Rockapps\RkLaravel\Models\BankTransfer;

class BankTransferService
{
    public static function validate(BankTransfer $bankTransfer)
    {
        return $bankTransfer;
    }
}
