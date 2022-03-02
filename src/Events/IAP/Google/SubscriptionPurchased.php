<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionPurchased extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionPurchased $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
