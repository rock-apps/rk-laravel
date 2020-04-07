<?php

namespace App\Api\V1\Controllers;

use App\Api\V1\Requests\OrderSaveRequest;
use App\Constants\ParameterKeys;
use App\Events\OrderCreated;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Transformers\OrderTransformer;
use Auth;
use DB;
use Dingo\Api\Http\Request;
use Exception;
use Illuminate\Http\JsonResponse;

/**
 * @group MyTraps
 *
 * MyTrap API Requests
 */
class OrderController extends ApiController
{
    /**
     * Get All Orders
     *
     * @param Request $request
     * @return JsonResponse
     * @transformerCollection \App\Transformers\MyTrapTransformer
     */
    public function index(Request $request)
    {
        $orders = Order::filter($request->all())->get();

        return $this->showAll($orders);
    }

    /**
     * Create new Order
     *
     * Create a new Order description
     *
     * @param OrderSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \App\Transformers\myTrapTransformer
     */
    public function store(OrderSaveRequest $request)
    {
        DB::beginTransaction();
        /** @var User $user */
        $user = Auth::getUser();
        if ($user->hasRole(ParameterKeys::ROLE_ADMIN)) {
            $order = new Order($request->all());
        } else {
            $order = new Order($request->all());
            $order->user_id = $user->id;
        }

        $order->save();
        $order = $order->attachTraps($request->get('order_traps'));
        $order->save();

        $payment = new Payment();
        $payment->payable_id = $order->user_id;
        $payment->payable_type = User::class;
        $payment->relateable_id = $order->id;
        $payment->relateable_type = Order::class;
        $payment->value = $order->value;
        $payment->gateway = $request->get('type_payment');
        $payment->credit_card_id = $request->get('credit_card_id');
        $payment->async = false;
        $payment->charge("PEDIDO-{$order->id}");

        DB::commit();

        event(new OrderCreated($order));

        return $this->showOne($order, 201);
    }

    /**
     * Get specific Order
     *
     * @transformer \App\Transformers\OrderTransform
     * @queryParam MyTrap required The id of the MyTrap.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var Order $order */
        $order = Order::filter()->whereId($id)->firstOrFail();

        return $this->showOne($order, 200, OrderTransformer::class);
    }

}
