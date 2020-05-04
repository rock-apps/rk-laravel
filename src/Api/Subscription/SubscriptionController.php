<?php

namespace Rockapps\RkLaravel\Api\Subscription;

use Exception;
use Illuminate\Http\Request;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\CreditCard;
use Rockapps\RkLaravel\Models\Plan;
use Rockapps\RkLaravel\Models\Subscription;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\SubscriptionTransformer;

/**
 * @group Subscription
 *
 * Subscription API Requests
 */
class SubscriptionController extends ControllerBase
{
    /**
     * Get All Subscriptions
     *
     * @return \Illuminate\Http\JsonResponse
     * @transformerCollection \Rockapps\RkLaravel\Transformers\SubscriptionTransformer
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index()
    {
        $subscriptions = Subscription::filter(request()->all())->get();

        return $this->showAll($subscriptions, 200, SubscriptionTransformer::class);
    }


    /**
     * Get specific Subscription
     *
     * @transformer \Rockapps\RkLaravel\Transformers\SubscriptionTransformer
     * @queryParam Subscription required The id of the Subscription.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        /** @var Subscription $subscription */
        $subscription = Subscription::filter()->where('id', '=', $id)->firstOrFail();

        return $this->showOne($subscription, 200, SubscriptionTransformer::class);
    }

    /**
     * Cancel specific Subscription
     *
     * @transformer \Rockapps\RkLaravel\Transformers\SubscriptionTransformer
     * @queryParam Subscription required The id of the Subscription.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Container\EntryNotFoundException
     * @throws \SM\SMException
     */
    public function cancel($id)
    {
        /** @var Subscription $subscription */
        $subscription = Subscription::filter([])->whereId($id)->firstOrFail();

        $subscription->apply(Subscription::STATUS_CANCELED);
        $subscription->save();

        return $this->showOne($subscription, 200, SubscriptionTransformer::class);
    }

    /**
     * Add subscription to User
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * @transformer \Rockapps\RkLaravel\Transformers\SubscriptionTransformer
     */
    public function addToUser(Request $request)
    {
        $subscription = new Subscription();
        $subscription->plan_id = $request->get('plan_id');
        $subscription->payment_method = Subscription::PAYMENT_METHOD_FREE;
        $subscription->mode = $request->get('mode');
        $subscription->gateway = Subscription::GATEWAY_MANUAL;
        $subscription->payer_type = User::class;
        $subscription->payer_id = $request->get('user_id');
        $subscription->credit_card_id = $request->get('credit_card_id');
        $subscription->current_period_start = $request->get('current_period_start', now());
        $subscription->current_period_end = $request->get('current_period_end');
        $subscription->subscriber_type = User::class;
        $subscription->subscriber_id = $request->get('user_id');
        $subscription->save();

        \DB::commit();
        $subscription->refresh();
        return $this->showOne($subscription, 201, SubscriptionTransformer::class);
    }

    /**
     * Subscription Purchase
     *
     * @transformer \Rockapps\RkLaravel\Transformers\SubscriptionTransformer
     * @queryParam Subscription required The id of the Subscription.
     * @param SubscriptionSubscribeRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function subscribe(SubscriptionSubscribeRequest $request)
    {
        $user = \Auth::getUser();
        \DB::beginTransaction();

        /** @var Plan $plan */
        $plan = Plan::filter(['id' => $request->get('plan_id')])->firstOrFail();
        /** @var CreditCard $card */
        $card = CreditCard::filter(['id' => $request->get('credit_card_id')])->firstOrFail();

        $subscription = new Subscription();
        $subscription->plan_id = $plan->id;
        $subscription->payment_method = Subscription::PAYMENT_METHOD_CREDIT_CARD;
        $subscription->mode = Subscription::MODE_RECURRENT;
        $subscription->gateway = Subscription::GATEWAY_PAGARME;
        $subscription->payer_type = User::class;
        $subscription->payer_id = $user->id;
        $subscription->credit_card_id = $card->id;
        $subscription->subscriber_type = User::class;
        $subscription->subscriber_id = $user->id;
        $subscription->save();

        \DB::commit();
        $subscription->refresh();
        return $this->showOne($subscription, 201, SubscriptionTransformer::class);
    }

}
