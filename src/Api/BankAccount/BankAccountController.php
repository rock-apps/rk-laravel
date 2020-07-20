<?php

namespace Rockapps\RkLaravel\Api\BankAccount;

use Auth;
use DB;
use Exception;
use Rockapps\RkLaravel\Api\ControllerBase;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeBankAccount;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeRecipient;
use Rockapps\RkLaravel\Models\BankAccount;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Transformers\BankAccountTransformer;

/**
 * @resource BankAccount
 * @group BankAccounts
 *
 * BankAccount API Requests
 */
class BankAccountController extends ControllerBase
{
    /**
     * Get All BankAccounts
     *
     * @transformerCollection \Rockapps\RkLaravel\Transformers\BankAccountTransformer
     * @param BankAccountIndexRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws \Illuminate\Validation\ValidationException
     * @authenticated
     */
    public function index(BankAccountIndexRequest $request)
    {
        $BankAccounts = BankAccount::filter($request->all())->get();

        return $this->showAll($BankAccounts, 200, BankAccountTransformer::class);
    }

    /**
     * Create new BankAccount
     *
     * Create a new BankAccount description
     *
     * @transformer \Rockapps\RkLaravel\Transformers\BankAccountTransformer
     * @authenticated
     * @param BankAccountSaveRequest $request
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     */
    public function store(BankAccountSaveRequest $request)
    {
        DB::beginTransaction();
        $data = $request->all(['bank_code', 'agencia', 'agencia_dv', 'conta', 'conta_dv', 'document_number', 'legal_name', 'type']);

        $user = Auth::getUser();
        $user_class = config('rk-laravel.user.model',User::class);
        $user = $user_class::whereId($user->id)->firstOrFail();
        if ($user->hasRole('admin')) {
            $user = $user_class::whereId($request->get('owner_id'))->firstOrFail();
        }
        $account = PagarMeBankAccount::create($user,
            $data['bank_code'],
            $data['agencia'],
            $data['agencia_dv'],
            $data['conta'],
            $data['conta_dv'],
            $data['document_number'],
            $data['legal_name'],
            $data['type']
        );

        $recipient = PagarMeRecipient::save($account,
            $user,
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_enabled'),
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_interval'),
            config('rk-laravel.bank_transfer.pgm_receiver_transfer_day')
        );

        DB::commit();

        return $this->showOne($recipient->bankAccount, 201, BankAccountTransformer::class);
    }

    /**
     * Delete BankAccount
     *
     * @authenticated
     * @queryParam id required The id of the BankAccount.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * @response { "message" : "ok" }
     */
    public function destroy($id)
    {
        /** @var BankAccount $BankAccount */
        $BankAccount = BankAccount::filter()->where('id', $id)->firstOrFail();

        $BankAccount->delete();

        return $this->successDelete();
    }

}
