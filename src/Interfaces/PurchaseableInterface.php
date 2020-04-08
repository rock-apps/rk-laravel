<?php

namespace Rockapps\RkLaravel\Interfaces;

interface PurchaseableInterface
{
    const STATUS_CONFIRMED = 'CONFIRMED';
    const STATUS_PENDING = 'PENDING';
    const STATUS_BLOCKED = 'BLOCKED';

//    protected function getGraph();

    public function isConfirmed();

    public function CONFIRMED();

    public function PENDING();

    public function BLOCKED();
}

