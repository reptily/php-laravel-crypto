<?php

namespace App\Core\Services;

interface BlockchainServiceInterface
{
    public function getConfirmations(string $txHash, string $currency): int;
}
