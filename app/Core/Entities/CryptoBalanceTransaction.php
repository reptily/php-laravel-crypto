<?php

namespace App\Core\Entities;

class CryptoBalanceTransaction
{

    public function __construct(
        public int $id,
        public int $userId,
        public string $currency,
        public string $amount,
        public string $type,
        public ?string $reference = null,
        public ?string $txHash = null,
        public string $status,
        public ?string $withdrawalAddress = null,
    ) {
    }
}