<?php

namespace Rockapps\RkLaravel\Api\Payment;

use DB;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMe;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Transformers\PaymentTransformer;

/**
 * @resource Payment
 * @group Payments
 *
 * Payment API Requests
 */
class PaymentController extends ControllerBase
{
    /**
     * Get All Payments
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\PaymentTransformer
     * @param PaymentIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index(PaymentIndexRequest $request)
    {
        $payments = Payment::filter($request->all())->get();

        return $this->showAll($payments, 200, PaymentTransformer::class);
    }

    /**
     * Get specific Payment
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PaymentTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $payment = Payment::filter()->whereId($id)->firstOrFail();

        return $this->showOne($payment, 200, PaymentTransformer::class);
    }

    /**
     * Update Payment Status
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PaymentTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @param $status
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function changeStatus($id, $status)
    {
        DB::beginTransaction();
        $payment = Payment::filter()->whereId($id)->firstOrFail();
        $status = Str::upper($status);

        $payment->apply($status);
        $payment->save();

        DB::commit();

        return $this->showOne($payment, 200, PaymentTransformer::class);
    }

    /**
     * Create new Plan
     *
     * @transformer \Rockapps\RkLaravel\Transformers\PlanTransformer
     * @authenticated
     * @param PaymentCreateRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function store(PaymentCreateRequest $request)
    {
        DB::beginTransaction();
        $payment = new Payment($request->all());
        $payment->save();
        $payment->charge($request->get('item_title', 'Pagamento Individual'));
        DB::commit();

        return $this->showOne($payment, 201, PaymentTransformer::class);
    }

    /**
     * Update Payment
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PaymentTransformer
     * @param PaymentSaveRequest $request
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function update(PaymentSaveRequest $request, $id)
    {
        DB::beginTransaction();
        $payment = Payment::filter()->whereId($id)->firstOrFail();

        $payment->fill($request->except(['payer_type', 'payer_id', 'purchaseable_type', 'purchaseable_id']));
        $payment->save();
        DB::commit();
        return $this->showOne($payment, 200, PaymentTransformer::class);
    }

    /**
     * Receive webhook from Pagar.Me gateways
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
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
