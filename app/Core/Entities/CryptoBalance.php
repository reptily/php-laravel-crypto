<?php

namespace App\Core\Entities;

class CryptoBalance
{
    public function __construct(
        public int $id,
        public int $userId,
        public string $currency,
        public string $balance,
    ) {
    }

    public function hasSufficientBalance(string $amount): bool
    {
        return bccomp($this->balance, $amount, 18) >= 0;
    }
}
