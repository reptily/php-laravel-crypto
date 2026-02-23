<?php

namespace App\Core\DTOs;

use App\Core\Entities\CryptoBalance;

class WithdrawResultDTO
{
    public function __construct(
        public CryptoBalance $balance,
        public int $transactionId,
    ) {
    }
}
