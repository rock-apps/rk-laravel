<?php

namespace Rockapps\RkLaravel\Events\IAP\Google;

class SubscriptionPriceChangeConfirmed extends IAPGoogleBaseEvent
{
    public function handle(\Imdhemy\Purchases\Events\GooglePlay\SubscriptionPriceChangeConfirmed $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
