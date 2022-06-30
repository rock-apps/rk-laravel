<?php

namespace Rockapps\RkLaravel\Interfaces;

interface PurchaseableInterface
{
    public const STATUS_DRAFT = 'DRAFT';
    public const STATUS_CONFIRMED_PURCHASE = 'CONFIRMED_PURCHASE';
    public const STATUS_PENDING_PURCHASE = 'PENDING_PURCHASE';
    public const STATUS_BLOCKED_PURCHASE = 'BLOCKED_PURCHASE';

//    protected function getGraph();

    public function isConfirmed();

    public function DRAFT();

    public function CONFIRMED_PURCHASE();

    public function PENDING_PURCHASE();

    public function BLOCKED_PURCHASE();
}

