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
        if (!$bankAccount) throw new ResourceException('Preencha a conta bancária');
        if (!$amount) throw new ResourceException('Preencha o valor');

        $data = [
            // Indica que o valor da transferência sairá da conta do recebedor identificado por este parâmetro. OBS: Caso o recipient_id seja passado, não é necessário passar bank_account_id
//            'recipient_id' => $bankAccount->pgm_recipient_id, // Saldo insuf
//            'recipient_id' => 're_ck44f0pnl00h75w6db3kc3pm3', // Saldo insuf

//            'bank_account_id' => $bankAccount->pgm_bank_id, //Either source or target should be company default recipient
//            'bank_account' => ['id' => $bankAccount->pgm_bank_id,], // Cria, porém com um banco novo
//            'bank_account' => $bankAccount->getAttributes(), // Cria, porém com um banco novo
            'bank_account' => [
                'bank_code' => $bankAccount->bank_code
            ],
            'amount' => number_format($amount, 2, '', ''),
            'metadata' => [
                'bank_id' => $bankAccount->id,
                'owner_id' => $bankAccount->owner_id,
                'owner_type' => $bankAccount->owner_type,
            ]
        ];
//        $data['bank_account']['id'] = $bankAccount->pgm_bank_id;
//dd($data);
        try {
            $pgm_transfer = PagarMe::initApi()->transfers()->create($data);
            dd($pgm_transfer);
            $transfer = new BankTransfer();
            $transfer->status = $pgm_transfer->status;
            $transfer->pgm_transfer_id = $pgm_transfer->id;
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
