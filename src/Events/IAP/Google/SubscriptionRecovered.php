<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionRecovered extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionRecovered $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
