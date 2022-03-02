<?php

namespace Rockapps\RkLaravel\Events\IAP\Apple;

use Carbon\Carbon;
use Imdhemy\Purchases\Events\PurchaseEvent;
use Imdhemy\Purchases\ServerNotifications\AppStoreServerNotification;
use Imdhemy\Purchases\Subscriptions\AppStoreSubscription;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Subscription;

class IAPAppleBaseEvent
{
    /**
     * @param PurchaseEvent $event
     * @param null $title
     */
    public function debug(PurchaseEvent $event, $title = null)
    {
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();
        $receipt = $subscription->getProviderRepresentation();


        $request = request()->all();

        try {
            unset($request['unified_receipt']['latest_receipt']);
        }catch (\Exception $e){}

        Sentry::capture($title ?? get_class($this), [
            '_data' => [
                'Receipt' => [
                    'transaction_id' => $receipt->getTransactionId(),
                    'expiration' => (string)$receipt->getExpiresDate()->getCarbon()
                ],
                'Subscription' => [
                    'transaction_id' => $uniqueIdentifier,
                    'expiration' => (string)$expirationTime->getCarbon()
                ],
            ],
            'notification' => $notification,
            'subscription' => $subscription,
            'uniqueIdentifier' => $uniqueIdentifier,
            'expirationTime' => $expirationTime,
            'request' => $request,
        ]);

        dump($notification);
        dump($subscription);
        dump($uniqueIdentifier);
        dump($expirationTime);
    }

    /**
     * @param PurchaseEvent $event
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public function updateExpirationTime(PurchaseEvent $event)
    {
        $notification = $event->getServerNotification();
        $subscription = $notification->getSubscription();
        $uniqueIdentifier = $subscription->getUniqueIdentifier();
        $expirationTime = $subscription->getExpiryTime();

        /** @var Subscription $subscription */
        $subscription = Subscription::where('apple_transaction_id', $uniqueIdentifier)->first();

        if ($subscription) {

            $subscription->current_period_end = (string)$expirationTime->getCarbon();

            if($subscription->isExpired() && $subscription->canApply(Subscription::STATUS_ENDED)) {
                $subscription->apply(Subscription::STATUS_ENDED);
            }

            $subscription->save();

            Sentry::capture("Assinatura Apple({$uniqueIdentifier}) #{$subscription->id} atualizada! ");

        } else {

            Sentry::capture("Assinatura Apple({$uniqueIdentifier}) não encontrada!");
        }
    }
}
