<?php

namespace App\Core\DTOs;

class WithdrawalStatusDTO
{
    public function __construct(
        public readonly string $status,
        public readonly ?string $txHash = null,
        public readonly ?bool $confirmations = null,
    ) {
    }
}