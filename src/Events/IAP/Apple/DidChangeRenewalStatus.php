<?php

namespace Rockapps\RkLaravel\Events\IAP\Apple;

class DidChangeRenewalStatus extends IAPAppleBaseEvent
{
    /**
     * @param \Imdhemy\Purchases\Events\AppStore\DidChangeRenewalStatus $event
     */
    public function handle(\Imdhemy\Purchases\Events\AppStore\DidChangeRenewalStatus $event)
    {
        $this->debug($event);

        $this->updateExpirationTime($event);
    }
}
