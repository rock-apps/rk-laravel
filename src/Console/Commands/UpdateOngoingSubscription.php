<?php

namespace Rockapps\RkLaravel\Console\Commands;

use DB;
use Illuminate\Console\Command;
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

        /** @var Subscription[] $subscriptions */
        $subscriptions = Subscription::query()
            ->whereIn('status', [
                Subscription::STATUS_PAID,
            ])
            ->whereIn('gateway', [Subscription::GATEWAY_INTERNAL, Subscription::GATEWAY_MANUAL])
            ->whereDate('current_period_end','<',now()->format('Y-m-d'))
            ->get();

        DB::beginTransaction();
        foreach ($subscriptions as $subscription) {
            $subscription->apply(Subscription::STATUS_ENDED);
            $subscription->save();
        }
        DB::commit();

        return 0;
    }
}
