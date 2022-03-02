<?php
namespace Rockapps\RkLaravel\Events\IAP\Apple;


use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Subscription;

class  DidFailToRenew extends IAPAppleBaseEvent
{
    /**
     * @param \Imdhemy\Purchases\Events\AppStore\DidFailToRenew $event
     */
    public function handle(\Imdhemy\Purchases\Events\AppStore\DidFailToRenew $event)
    {
        $this->debug($event);
        // The following data can be retrieved from the event
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();

        /** @var Subscription $subscription */
        $subscription = Subscription::where('apple_transaction_id', $uniqueIdentifier)->first();
        if($subscription) {
//            $subscription->apply(Subscription::STATUS_CANCELED);
            $subscription->current_period_end = (string) $expirationTime->getCarbon();
            $subscription->expired_at = (string) $expirationTime->getCarbon();
            $subscription->save();
            Sentry::capture("Assinatura {$subscription->id} atualizada! ");
        }else{
            Sentry::capture('Assinatura não encontrada!');
        }
    }
}
