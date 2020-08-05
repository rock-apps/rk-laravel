<?php


namespace Rockapps\RkLaravel\Traits\Services;

use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Interfaces\PayerInterface;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;

trait SubscriptionServiceTrait
{
    /**
     * @param Plan $plan
     * @param PayerInterface $payerBalanceChecker
     * @param PayerInterface $payer
     * @param $subscriber
     * @return Subscription
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public static function createBalance(Plan $plan, $payerBalanceChecker, $payer, $subscriber)
    {
        \DB::beginTransaction();

        if ($plan->value > $payerBalanceChecker->getBalance()) {
            throw new ResourceException('Saldo suficiente para assinar este plano');
        }

        $subscription = new Subscription();
        $subscription->plan_id = $plan->id;
        $subscription->payment_method = Subscription::PAYMENT_METHOD_BALANCE;
        $subscription->mode = Subscription::MODE_SINGLE;
        $subscription->gateway = Subscription::GATEWAY_BALANCE;
        $subscription->payer_type = get_class($payer);
        $subscription->payer_id = $payer->id;
        $subscription->subscriber_type = get_class($subscriber);
        $subscription->subscriber_id = $subscriber->id;
        $subscription->current_period_start = now();
        $subscription->current_period_end = now()->addDays($plan->days);
        $subscription->save();
        $subscription->apply(Subscription::STATUS_PAID);
        $subscription->save();

        $payment = new Payment();
        $payment->gateway = Payment::GATEWAY_BALANCE;
        $payment->value = $plan->value;
        $payment->status = Payment::STATUS_PAID;
        $payment->async = false;
        $payment->payer_id = $payer->id;
        $payment->payer_type = get_class($payer);
        $payment->subscription_id = $subscription->id;
        $payment->direction = Payment::DIRECTION_INCOME;
        $payment->purchaseable_id = $subscription->id;
        $payment->purchaseable_type = Subscription::class;
        $payment->save();

        \DB::commit();
        $subscription->refresh();

        return $subscription;
    }

    /**
     * @param $receiptBase64Data
     * @param PayerInterface $payer
     * @param $subscriber
     * @return Subscription
     * @throws \GuzzleHttp\Exception\GuzzleException
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     * @noinspection PhpUndefinedClassInspection
     */
    public static function createIapIos($receiptBase64Data, $payer, $subscriber)
    {
        \DB::beginTransaction();
        $sharedSecret = env('APPLE_IAP_SECRET');
        if (!$sharedSecret) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException('APPLE_IAP_SECRET não definido');
        }

        $sandbox = env('APPLE_IAP_SANDBOX', true);

        if ($sandbox) {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_SANDBOX);
        } else {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_PRODUCTION);
        }

        try {
            $response = $validator->setSharedSecret($sharedSecret)->setReceiptData($receiptBase64Data)->validate(); // use setSharedSecret() if for recurring subscriptions
        } catch (\Exception $e) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException('Erro ao confirmar dados na Apple. ' . $e->getMessage());
        }

        if (!$response->isValid()) {
            throw new \Rockapps\RkLaravel\Exceptions\ResourceException("O código do recibo IAP iOS não é válido. Código " . $response->getResultCode() . ".");
        }

        $purchases = $response->getPurchases();
        $last_purchase = $purchases[count($purchases) - 1];

        /** @var Plan $plan */
        $plan = Plan::filter()->whereAppleProductId($last_purchase->getProductId())->firstOrFail();

        $subscription = new Subscription();
        $subscription->plan_id = $plan->id;
        $subscription->payment_method = Subscription::PAYMENT_METHOD_IAP;
        $subscription->iap_receipt_id = $receiptBase64Data;
        $subscription->mode = Subscription::MODE_RECURRENT;
        $subscription->gateway = Subscription::GATEWAY_APPLE;
        $subscription->payer_type = get_class($payer);
        $subscription->payer_id = $payer->id;
        $subscription->subscriber_type = get_class($subscriber);
        $subscription->subscriber_id = $subscriber->id;
        $subscription->current_period_start = $last_purchase->getPurchaseDate()->subHours(3)->format('Y-m-d H:i:s');
        $subscription->current_period_end = $last_purchase->getExpiresDate()->subHours(3)->format('Y-m-d H:i:s');
        $subscription->save();

        $subscription->apply(Subscription::STATUS_PAID);
        $subscription->save();
        \DB::commit();

        return $subscription;
    }
}
