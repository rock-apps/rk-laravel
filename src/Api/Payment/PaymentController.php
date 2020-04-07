<?php

namespace App\Api\V1\Controllers;

use App\Api\V1\Requests\PaymentIndexRequest;
use App\Api\V1\Requests\PaymentSaveRequest;
use App\Helpers\PagarMe;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * @resource Payment
 * @group Payments
 *
 * Payment API Requests
 */
class PaymentController extends ApiController
{
    /**
     * Get All Payments
     *
     * @transformerCollection \App\Transformers\PaymentTransformer
     * @param PaymentIndexRequest $request
     * @return JsonResponse
     * @authenticated
     */
    public function index(PaymentIndexRequest $request)
    {
//        var_dump($request->all());
        $query = Payment::filter($request->all());

        $payments = $query->get();

        return $this->showAll($payments);
    }

    /**
     * Create new Payment
     *
     * Create a new payment description
     *
     * @transformer \App\Transformers\PaymentTransformer
     * @authenticated
     * @param PaymentSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function store(PaymentSaveRequest $request)
    {
        DB::beginTransaction();
        /** @var User $user */
        $user = User::findOrFail($request->get('payable_id'));

        $payment = new Payment();
        $payment->payable_id = $user->id;
        $payment->payable_type = User::class;
        $payment->relateable_id = $request->get('relateable_id');
        $payment->relateable_type = Order::class;
        $payment->value = $request->get('value');
        $payment->gateway = $request->get('gateway');
        $payment->credit_card_id = $request->get('credit_card_id');
        $payment->boleto_instructions = $request->get('boleto_instructions');
        $payment->boleto_expiration_date = $request->get('boleto_expiration_date');
        $payment->credit_card_id = $request->get('credit_card_id');
        $payment->async = $request->get('type_payment') === Payment::GATEWAY_PAGARME_CC;
        $payment->charge("PEDIDO-" . $request->get('relateable_id'));


        DB::commit();

        return $this->showOne($payment, 201);
    }

    /**
     * Get specific Payment
     *
     * @authenticated
     * @transformer \App\Transformers\PaymentTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id)
    {
        /** @var Payment $payment */
        $payment = Payment::findOrFail($id);

        $payment->canView(Auth::getUser(), true);

        return $this->showOne($payment, 200);
    }

    /**
     * Update Payment Status
     *
     * @authenticated
     * @transformer \App\Transformers\PaymentTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @param $status
     * @return JsonResponse
     * @throws Exception
     */
    public function change_status($id, $status)
    {
        DB::beginTransaction();
        /** @var Payment $payment */
        $payment = Payment::findOrFail($id);
        $status = Str::upper($status);

        if ($payment->status !== $status) {
            $payment->changeStatusAndNotify($status);
        }

        DB::commit();

        return $this->showOne($payment, 200);
    }

    /**
     * Update Payment
     *
     * @authenticated
     * @transformer \App\Transformers\PaymentTransformer
     * @param PaymentSaveRequest $request
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(PaymentSaveRequest $request, $id)
    {
        DB::beginTransaction();
        /** @var Payment $payment */
        $payment = Payment::findOrFail($id);

        $payment->fill($request->except(['relatable_type', 'relatable_id']));
        $payment->save();
        DB::commit();
        return $this->showOne($payment, 200);
    }

    /**
     * Delete Payment
     *
     * @authenticated
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var Payment $payment */
        $payment = Payment::findOrFail($id);

        $payment->delete();

        return $this->successDelete();
    }

    /**
     * Receive webhook from Pagar.Me gateways
     *
     *
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     * @response OK
     * @bodyParam notification string Gateway notification token
     */
    public function webhooksPagarMe(Request $request)
    {
        DB::beginTransaction();
        PagarMe::webhook($request);
        DB::commit();
        return $this->successResponse('OK', 200);
    }

}
