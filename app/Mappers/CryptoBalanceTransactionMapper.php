<?php

namespace App\Mappers;

use App\Core\Entities\CryptoBalanceTransaction;
use App\Models\CryptoBalanceTransaction as CryptoBalanceTransactionModel;

class CryptoBalanceTransactionMapper
{
    public function toEntity(CryptoBalanceTransactionModel $model): CryptoBalanceTransaction
    {
        return new CryptoBalanceTransaction(
            id: $model->id,
            userId: $model->user_id,
            currency: $model->currency,
            amount: (string) $model->amount,
            type: $model->type,
            reference: $model->reference,
            txHash: $model->tx_hash,
            status: $model->status,
            withdrawalAddress: $model->withdrawal_address,
        );
    }

    public function toModel(CryptoBalanceTransaction $entity): array
    {
        return [
            'user_id' => $entity->userId,
            'currency' => $entity->currency,
            'amount' => $entity->amount,
            'type' => $entity->type,
            'reference' => $entity->reference,
            'tx_hash' => $entity->txHash,
            'status' => $entity->status,
            'withdrawal_address' => $entity->withdrawalAddress,
        ];
    }
}