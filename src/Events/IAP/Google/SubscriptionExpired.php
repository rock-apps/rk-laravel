<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionExpired extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionExpired $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
