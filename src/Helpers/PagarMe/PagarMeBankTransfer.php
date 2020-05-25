<?php

namespace Rockapps\RkLaravel\Helpers\PagarMe;


use Carbon\Carbon;
use Dingo\Api\Exception\ResourceException;
use PagarMe\Exceptions\PagarMeException;
use Rockapps\RkLaravel\Models\BankAccount;
use Rockapps\RkLaravel\Models\BankTransfer;

class PagarMeBankTransfer
{

    /**
     * @param BankAccount $bankAccount
     * @param $amount
     * @return bool|BankTransfer
     */
    public static function create(BankAccount $bankAccount, $amount)
    {
        if (!$amount) throw new ResourceException('Função não implementada. Precisa fazer o split na transação antes');

        if (!$bankAccount) throw new ResourceException('Preencha a conta bancária');
        if (!$amount) throw new ResourceException('Preencha o valor');

        $data = [
            // É necessário que o marketplace possua saldo para recebero o saldo só é disponibilizado na conta dele através de split
            'recipient_id' => $bankAccount->pgm_recipient_id, // Saldo insuf
            'amount' => number_format($amount, 2, '', ''),
            'metadata' => [
                'bank_id' => $bankAccount->id,
                'owner_id' => $bankAccount->owner_id,
                'owner_type' => $bankAccount->owner_type,
            ]
        ];

//dd($data);
        try {
            $pgm_transfer = PagarMe::initApi()->transfers()->create($data);
            dd($pgm_transfer);
            $transfer = new BankTransfer();
            $transfer->status = $pgm_transfer->status;
            $transfer->pgm_transfer_id = $pgm_transfer->id;
            $transfer->pgm_recipient_id = $bankAccount->pgm_recipient_id;
            $transfer->pgm_transaction_id = $bankAccount->transaction->id;
            $transfer->bank_account_id = $bankAccount->id;
            $transfer->value = $amount;
            $transfer->fee = $pgm_transfer->fee / 100;
            $transfer->type = $pgm_transfer->type;
//            $transfer->funding_at = Carbon::parse($pgm_transfer->funding_date)->format('Y-m-d H:i:s');
            $transfer->funding_estimated_at = Carbon::parse($pgm_transfer->funding_estimated_date)->format('Y-m-d H:i:s');
            $transfer->transfered_id = $bankAccount->owner_id;
            $transfer->transfered_type = $bankAccount->owner_type;
            dd($pgm_transfer, $transfer->getAttributes());
            $transfer->save();
            return $transfer;

        } catch (PagarMeException $e) {
            PagarMe::processException($e, $data);
        }
        return false;
    }

}
