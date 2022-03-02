<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionOnHold extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionOnHold $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
