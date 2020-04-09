<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;

use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Models\Subscription;

class PagarMeSubscription
{
    /**
     * @param Subscription $subscription
     * @return bool|Subscription
     */
    public static function save(Subscription $subscription)
    {
        try {
            if ($subscription->pgm_subscription_id) {
                $data = [
                    'id' => $subscription->pgm_subscription_id,
                    'name' => $subscription->name,
                    'trial_days' => $subscription->trial_days,
                    'invoice_reminder' => $subscription->invoice_reminder,
                ];
                PagarMe::initApi()->subscriptions()->update($data);
            } else {
                $data = $subscription->getAttributes();
                $data['payment_method'] = \explode(',', $subscription->payment_method);
                $data['amount'] = $subscription->value;
                $pgm_bank = PagarMe::initApi()->subscriptions()->create($data);
                $subscription->pgm_subscription_id = $pgm_bank->id;
                $subscription->save();
            }
            return $subscription;

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $subscription->getAttributes());
        }
        return false;
    }

    /**
     * @param Subscription $subscription
     * @return Subscription
     */
    public static function sync(Subscription $subscription)
    {
        if($subscription->gateway !== Subscription::GATEWAY_PAGARME) {
            throw new ResourceException('Esta subscriptiono não é do Pagar.Me');
        }

        try {
            $pmg_subscription = PagarMe::initApi()->subscriptions()->get(['id'=>$subscription->pgm_subscription_id]);
//            $pmg_subscription->status
            return $subscription;

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $subscription->getAttributes());
        }
        return $subscription;
    }

}
