<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Subscription;

class UpdateOngoingSubscription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update subscription status';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     * @throws \Exception
     */
    public function handle()
    {
        $this->syncPgmStatus();
        $this->syncIapIosStatus();
        $this->updateEndedSubscriptions();


        return 0;
    }

    private function syncPgmStatus()
    {
        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [
                Subscription::STATUS_PAID,
                Subscription::STATUS_PENDING_PAYMENT,
                Subscription::STATUS_TRIALING,
            ])
            ->whereIn('gateway', [Subscription::GATEWAY_PAGARME])
            ->get();

        DB::beginTransaction();
        foreach ($subscriptions as $subscription) {
            $subscription->syncWithGateway();
            $subscription->save();
        }
        DB::commit();

    }

    private function syncIapIosStatus()
    {
        \DB::beginTransaction();
        $sharedSecret = env('APPLE_IAP_SECRET');
        if (!$sharedSecret) {
            Sentry::capture('APPLE_IAP_SECRET não definido');
            return 0;
        }

        $sandbox = env('APPLE_IAP_SANDBOX', true);

        if ($sandbox) {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_SANDBOX);
        } else {
            $validator = new \ReceiptValidator\iTunes\Validator(\ReceiptValidator\iTunes\Validator::ENDPOINT_PRODUCTION);
        }

        $subscriptions = Subscription::whereGateway(Subscription::GATEWAY_APPLE)
            ->whereStatus(Subscription::STATUS_PAID)
            ->get();
        foreach ($subscriptions as $subscription) {

            try {
                $response = $validator->setSharedSecret($sharedSecret)->setReceiptData($subscription->iap_receipt_id)->validate();
                if ($response->isValid()) {
                    $purchases = $response->getPurchases();
                    $last_purchase = $purchases[count($purchases) - 1];

                    $subscription->current_period_start = $last_purchase->getPurchaseDate()->subHours(3)->format('Y-m-d H:i:s');
                    $subscription->current_period_end = $last_purchase->getExpiresDate()->subHours(3)->format('Y-m-d H:i:s');
                    $subscription->save();

                    if (now() > $last_purchase->getExpiresDate()) {
                        $subscription->apply(Subscription::STATUS_ENDED);
                        $subscription->save();
                    }
                } else {
                    Sentry::capture("O código do recibo IAP iOS não é válido. Código " . $response->getResultCode() . ".", $subscription->toArray());
                }
            } catch (\Exception $e) {
                Sentry::capture('Erro ao confirmar dados na Apple. ' . $e->getMessage(), $subscription->toArray());
            }
        }

        \DB::commit();

    }

    private function updateEndedSubscriptions()
    {
        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [
                Subscription::STATUS_PAID,
            ])
            ->whereIn('gateway', [Subscription::GATEWAY_BALANCE, Subscription::GATEWAY_MANUAL])
            ->whereDate('current_period_end', '<', now()->format('Y-m-d'))
            ->get();

        DB::beginTransaction();
        foreach ($subscriptions as $subscription) {
            $subscription->apply(Subscription::STATUS_ENDED);
            $subscription->save();
        }
        DB::commit();
    }
}
