<?php

namespace App\Mappers;

use App\Core\Entities\CryptoBalance;
use App\Models\CryptoBalance as CryptoBalanceModel;

class CryptoBalanceMapper
{
    public function toEntity(CryptoBalanceModel $model): CryptoBalance
    {
        return new CryptoBalance(
            id: $model->id,
            userId: $model->user_id,
            currency: $model->currency,
            balance: (string) $model->balance,
        );
    }
}
