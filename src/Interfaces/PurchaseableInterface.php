<?php

namespace Rockapps\RkLaravel\Interfaces;

interface PurchaseableInterface
{
    const STATUS_GRANTED = 'GRANTED';
    const STATUS_PENDING = 'PENDING';
    const STATUS_BLOCKED = 'BLOCKED';

    public function confirmPaid();

    public function confirmRefused();
}

