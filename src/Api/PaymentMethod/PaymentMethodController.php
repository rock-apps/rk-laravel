<?php

namespace Rockapps\RkLaravel\Api\PaymentMethod;

use DB;
use Dingo\Api\Http\Request;
use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Models\Payment;
use Rockapps\RkLaravel\Models\PaymentMethod;
use Rockapps\RkLaravel\Transformers\PaymentMethodTransformer;

/**
 * @resource PaymentMethod
 * @group PaymentMethods
 *
 * PaymentMethod API Requests
 */
class PaymentMethodController extends ControllerBase
{
    /**
     * Get All PaymentMethods
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\PaymentMethodTransformer
     * @param PaymentMethodIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function index(PaymentMethodIndexRequest $request)
    {
        $payment_methods = PaymentMethod::filter($request->all())->get();

        return $this->showAll($payment_methods, 200, PaymentMethodTransformer::class);
    }

    /**
     * Get All PaymentMethods
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\PaymentMethodTransformer
     * @param PaymentMethodIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @authenticated
     * @throws \Illuminate\Validation\ValidationException
     */
    public function getOptionsGateways(Request $request)
    {
        $gateways = config('rk-laravel.payment.methods', [
            [
                'value' => PaymentMethod::GATEWAY_MANUAL,
                'label' => PaymentMethod::GATEWAY_NAME[PaymentMethod::GATEWAY_MANUAL],
                'methods' => [
                    ['value' => Payment::GATEWAY_CASH, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_CASH]],
                    ['value' => Payment::GATEWAY_FATURA, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_FATURA]],
                    ['value' => Payment::GATEWAY_BANK_TRANSFER, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_BANK_TRANSFER]],
                    ['value' => Payment::GATEWAY_BALANCE, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_BALANCE]],
                    ['value' => Payment::GATEWAY_MANUAL, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_MANUAL]],
                    ['value' => Payment::GATEWAY_METHOD_IAP_APPLE, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_METHOD_IAP_APPLE]],
                    ['value' => Payment::GATEWAY_METHOD_IAP_GOOGLE, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_METHOD_IAP_GOOGLE]],
                    ['value' => Payment::GATEWAY_VOUCHER, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_VOUCHER]],
                ],
            ],
            [
                'value' => PaymentMethod::GATEWAY_PGM,
                'label' => PaymentMethod::GATEWAY_NAME[PaymentMethod::GATEWAY_PGM],
                'methods' => [
                    ['value' => Payment::GATEWAY_PAGARME_CC, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_PAGARME_CC]],
                    ['value' => Payment::GATEWAY_PAGARME_BOLETO, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_PAGARME_BOLETO]],
                    ['value' => Payment::GATEWAY_PAGARME_PIX, 'label' => Payment::GATEWAY_NAME[Payment::GATEWAY_PAGARME_PIX]],
                ]
            ]
        ]);

        return $this->showData(collect($gateways));
    }

    /**
     * Get specific PaymentMethod
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PaymentMethodTransformer
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $payment_method = PaymentMethod::filter()->whereId($id)->firstOrFail();

        return $this->showOne($payment_method, 200, PaymentMethodTransformer::class);
    }

    /**
     * Create new PaymentMethod
     *
     * @transformer \Rockapps\RkLaravel\Transformers\PlanTransformer
     * @authenticated
     * @param PaymentMethodSaveRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function store(PaymentMethodSaveRequest $request)
    {
        $user = \Auth::getUser();
        DB::beginTransaction();
        $payment_method = new PaymentMethod($request->except(['image_upload']));

        if ($user->hasRole('admin')) {
            $payment_method->company_id = $request->get('company_id');
        } else {
            $payment_method->company_id = $user->company_id;
        }

        $payment_method->save();

        if ($request->has('image_upload'))
            $payment_method->image = $this->addMedia($payment_method, $request->get('image_upload'));

        $payment_method->save();

        DB::commit();

        return $this->showOne($payment_method, 201, PaymentMethodTransformer::class);
    }

    /**
     * Update PaymentMethod
     *
     * @authenticated
     * @transformer \Rockapps\RkLaravel\Transformers\PaymentMethodTransformer
     * @param PaymentMethodSaveRequest $request
     * @queryParam id required The id of the payment.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function update(PaymentMethodSaveRequest $request, $id)
    {
        DB::beginTransaction();
        $payment_method = PaymentMethod::filter()->whereId($id)->firstOrFail();

        $payment_method->fill($request->except(['image_upload']));
        $payment_method->save();

        if ($request->has('image_upload'))
            $payment_method->image = $this->addMedia($payment_method, $request->get('image_upload'));

        $payment_method->save();

        DB::commit();
        return $this->showOne($payment_method, 200, PaymentMethodTransformer::class);
    }


    /**
     * Delete PaymentMethod
     *
     * @authenticated
     * @queryParam id required The id of the PaymentMethod.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var PaymentMethod $payment_method */
        $payment_method = PaymentMethod::filter()->where('id', $id)->firstOrFail();

        $payment_method->delete();

        return $this->successDelete();
    }
}
