<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionCanceled extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionCanceled $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
