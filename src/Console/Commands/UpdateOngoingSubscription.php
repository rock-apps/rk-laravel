<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Exceptions\ResourceException;
use Rockapps\RkLaravel\Helpers\Sentry;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Services\SubscriptionService;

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
        $this->syncGatewayStatus();
        $this->updateEndedSubscriptions();
        $this->onRenew();

        return 0;
    }

    private function onRenew()
    {

    }

    private function syncGatewayStatus()
    {
        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [
                Subscription::STATUS_PAID,
                Subscription::STATUS_PENDING_PAYMENT,
                Subscription::STATUS_TRIALING,
            ])
            ->whereIn('gateway', [
                Subscription::GATEWAY_PAGARME,
                Subscription::GATEWAY_APPLE,
            ])
            ->get();

        DB::beginTransaction();

        foreach ($subscriptions as $subscription) {
            try {
                $subscription->syncWithGateway();
                $subscription->save();
            } catch (\Exception $e) {
                Sentry::capture('SyncSubscription: '.$e->getMessage(), [
                    'subscription' => $subscription->getAttributes(),
                    'errors' => $subscription->getErrors()->getMessages()
                ]);
            }

            $subscription->checkRenewed();
        }
        DB::commit();
        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [Subscription::STATUS_ACTIVE_MANUAL])
            ->whereIn('gateway', [Subscription::GATEWAY_MANUAL])
            ->get();

        DB::beginTransaction();
        foreach ($subscriptions as $subscription) {
                if($subscription->isExpired()) {
                    $subscription->apply(Subscription::STATUS_ENDED);
                    $subscription->save();
                }
        }
        DB::commit();

    }

    private function updateEndedSubscriptions()
    {
        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [
                Subscription::STATUS_PAID,
            ])
            ->whereIn('gateway', [
                Subscription::GATEWAY_BALANCE,
                Subscription::GATEWAY_MANUAL
            ])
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
