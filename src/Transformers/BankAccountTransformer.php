<?php

namespace Rockapps\RkLaravel\Transformers;

use League\Fractal\TransformerAbstract;
use Rockapps\RkLaravel\Models\BankAccount;

class BankAccountTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param BankAccount $bankAccount
     * @return array
     */
    public function transform(BankAccount $bankAccount)
    {
        return [
            'id' => (int)$bankAccount->id,
            'bank_code' => (string)$bankAccount->bank_code,
            'agencia' => (string)$bankAccount->agencia,
            'agencia_dv' => (string)$bankAccount->agencia_dv,
            'conta' => (string)$bankAccount->conta,
            'conta_dv' => (string)$bankAccount->conta_dv,
            'document_number' => (string)$bankAccount->document_number,
            'legal_name' => (string)$bankAccount->legal_name,
            'type' => (string)$bankAccount->type,
            'owner_type' => (string)$bankAccount->owner_type,
            'owner_id' => (integer)$bankAccount->owner_id,
            'created_at' => (string)$bankAccount->created_at,
            'updated_at' => (string)$bankAccount->updated_at,
            'deleted_at' => isset($bankAccount->deleted_at) ? (string)$bankAccount->deleted_at : null,
        ];
    }
}
