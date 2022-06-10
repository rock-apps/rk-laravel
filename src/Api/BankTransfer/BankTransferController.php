<?php

namespace Rockapps\RkLaravel\Api\BankTransfer;

use Auth;
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeRecipient;
use Rockapps\RkLaravel\Models\BankAccount;
use Rockapps\RkLaravel\Models\BankTransfer;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Services\BankTransferService;
use Rockapps\RkLaravel\Transformers\BankTransferTransformer;

/**
 * @resource BankTransfer
 * @group BankTransfers
 *
 * BankTransfer API Requests
 */
class BankTransferController extends ControllerBase
{
    /**
     * Get All BankTransfers
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\BankTransferTransformer
     * @param BankTransferIndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @authenticated
     */
    public function index(BankTransferIndexRequest $request): JsonResponse
    {
        $class = config('rk-laravel.bank_transfer.model', BankTransfer::class);
        $bankTransfers = $class::filter($request->all())->get();

        return $this->showAll($bankTransfers, 200, config('rk-laravel.bank_transfer.transformer', BankTransferTransformer::class));
    }

    /**
     * Show BankTransfers
     *
     * @transformer \Rockapps\RkLaravel\Transformers\BankTransferTransformer
     * @authenticated
     * @param $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        $class = config('rk-laravel.bank_transfer.model', BankTransfer::class);
        $bankTransfer = $class::whereId($id)->filter()->firstOrFail();

        return $this->showOne($bankTransfer, 200, config('rk-laravel.bank_transfer.transformer', BankTransferTransformer::class));
    }

    /**
     * Create new BankTransfer
     *
     * Create a new BankTransfer description
     *
     * @transformer \Rockapps\RkLaravel\Transformers\BankTransferTransformer
     * @authenticated
     * @param BankTransferSaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @noinspection NullPointerExceptionInspection
     */
    public function store(BankTransferSaveRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $user = Auth::getUser();

        $user_class = config('rk-laravel.user.model', User::class);
        $user = $user_class::whereId($user->id)->firstOrFail();

        $class = config('rk-laravel.bank_transfer.model', BankTransfer::class);
        $bankTransfer = new $class();

        if ($user->hasRole('admin')) {
            $bankTransfer->fill($request->all());
        } else {

            if ($request->has('bank_account_id')) {
                $bankAccountObject = BankAccount::filter()->findOrFail($request->get('bank_account_id'));
            } else {
                $bankAccountObject = BankAccount::whereOwnerType(get_class($user))
                    ->whereOwnerId($user->id)
                    ->where('default', 1)
                    ->firstOrFail();
            }

            if (in_array($request->get('gateway'), [BankTransfer::GATEWAY_PAGARME_TRANSFER, BankTransfer::GATEWAY_PAGARME_PAYMENT_SPLIT], true)) {
                $bankAccountObject = PagarMeRecipient::save($bankAccountObject, $user, true);
            }

            $bankTransfer->transfered_type = get_class($user);
            $bankTransfer->transfered_id = $user->id;
            $bankTransfer->status = BankTransfer::STATUS_REQUESTED;
            $bankTransfer->bank_account_id = $bankAccountObject->id;
            $bankTransfer->gateway = $request->get('gateway');
            $bankTransfer->fee = 0;
            $bankTransfer->type = BankTransfer::TYPE_NEW;
            $bankTransfer->value = $request->get('value');

            /** @var BankTransferService $service */
            $service = config('rk-laravel.bank_transfer.service', BankTransferService::class);
            if ($service) {
                $bankTransfer = $service::validate($bankTransfer);
            }
        }

        $bankTransfer->save();

        DB::commit();

        return $this->showOne($bankTransfer, 201, config('rk-laravel.bank_transfer.transformer', BankTransferTransformer::class));
    }

    /**
     * Update BankTransfer
     *
     * @transformer \Rockapps\RkLaravel\Transformers\BankTransferTransformer
     * @authenticated
     * @param BankTransferSaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(BankTransferSaveRequest $request, $id): JsonResponse
    {
        DB::beginTransaction();

        $class = config('rk-laravel.bank_transfer.model', BankTransfer::class);
        $bankTransfer = $class::whereId($id)->filter()->firstOrFail();
        $bankTransfer->fill($request->all());
        $bankTransfer->save();

        DB::commit();

        return $this->showOne($bankTransfer, 200, config('rk-laravel.bank_transfer.transformer', BankTransferTransformer::class));
    }

    /**
     * Delete BankTransfer
     *
     * @authenticated
     * @queryParam id required The id of the BankTransfer.
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id): JsonResponse
    {
        /** @var BankTransfer $bankTransfer */
        $class = config('rk-laravel.bank_transfer.model', BankTransfer::class);
        $bankTransfer = $class::whereId($id)->filter()->firstOrFail();

        $bankTransfer->delete();

        return $this->successDelete();
    }

}
