<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionRevoked extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionRevoked $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
