<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionRenewed extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionRenewed $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
