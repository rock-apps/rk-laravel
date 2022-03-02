<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionPaused extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionPaused $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
