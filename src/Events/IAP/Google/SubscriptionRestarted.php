<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionRestarted extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionRestarted $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
