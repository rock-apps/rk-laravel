<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionDeferred extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionDeferred $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
