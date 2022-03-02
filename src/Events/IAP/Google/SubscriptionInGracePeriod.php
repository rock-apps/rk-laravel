<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionInGracePeriod extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionInGracePeriod $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
