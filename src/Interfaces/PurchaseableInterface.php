<?php

namespace Rockapps\RkLaravel\Interfaces;

interface PurchaseableInterface
{
    public function confirmPaid();

    public function confirmRefused();
}

